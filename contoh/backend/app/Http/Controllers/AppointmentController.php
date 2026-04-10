<?php

namespace App\Http\Controllers;

use App\Events\AppointmentStatusChanged;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /**
     * GET /api/appointments
     * Return authenticated patient's appointments sorted by slot date ascending.
     * Requirements: 3.6
     */
    public function index(Request $request): JsonResponse
    {
        $appointments = Appointment::with(['slot.doctor'])
            ->where('patient_id', Auth::id())
            ->join('slots', 'appointments.slot_id', '=', 'slots.id')
            ->orderBy('slots.date', 'asc')
            ->orderBy('slots.start_time', 'asc')
            ->select('appointments.*')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $appointments,
        ]);
    }

    /**
     * POST /api/appointments
     * Book a slot for the authenticated patient.
     * Requirements: 3.1, 3.2, 3.3, 3.4
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'slot_id' => 'required|exists:slots,id',
        ]);

        $slot = Slot::findOrFail($request->slot_id);

        // Check slot availability flag
        if (! $slot->is_available) {
            return response()->json([
                'success' => false,
                'message' => 'Slot is not available.',
            ], 422);
        }

        // Check capacity
        if ($slot->booked_count >= $slot->max_capacity) {
            return response()->json([
                'success' => false,
                'message' => 'Slot is at full capacity.',
            ], 422);
        }

        // Check for overlapping active appointments
        $slotDate      = Carbon::parse($slot->date)->toDateString();
        $slotStart     = Carbon::parse($slotDate . ' ' . $slot->start_time);
        $slotEnd       = Carbon::parse($slotDate . ' ' . $slot->end_time);

        $hasOverlap = Appointment::where('patient_id', Auth::id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereHas('slot', function ($query) use ($slotDate, $slotStart, $slotEnd) {
                $query->whereDate('date', $slotDate)
                    ->where(function ($q) use ($slotStart, $slotEnd) {
                        // Overlap condition: existing.start < new.end AND existing.end > new.start
                        $q->where('start_time', '<', $slotEnd->format('H:i:s'))
                          ->where('end_time', '>', $slotStart->format('H:i:s'));
                    });
            })
            ->exists();

        if ($hasOverlap) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an appointment at this time.',
            ], 422);
        }

        // Create appointment
        $appointment = Appointment::create([
            'patient_id' => Auth::id(),
            'slot_id'    => $slot->id,
            'status'     => 'pending',
        ]);

        // Increment booked_count and update availability if needed
        $slot->increment('booked_count');
        $slot->refresh();

        if ($slot->booked_count >= $slot->max_capacity) {
            $slot->update(['is_available' => false]);
        }

        $appointment->load('slot.doctor');

        event(new AppointmentStatusChanged($appointment));

        return response()->json([
            'success' => true,
            'data'    => $appointment,
        ], 201);
    }

    /**
     * PATCH /api/appointments/{id}/cancel
     * Cancel an appointment belonging to the authenticated patient.
     * Requirements: 3.7
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $appointment = Appointment::where('patient_id', Auth::id())->find($id);

        if (! $appointment) {
            // Either not found or belongs to another patient
            $exists = Appointment::find($id);
            return response()->json([
                'success' => false,
                'message' => $exists ? 'Forbidden.' : 'Appointment not found.',
            ], $exists ? 403 : 404);
        }

        if (! in_array($appointment->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel this appointment.',
            ], 422);
        }

        $slot      = $appointment->slot;
        $slotStart = Carbon::parse($slot->date->toDateString() . ' ' . $slot->start_time);

        if (Carbon::now()->diffInMinutes($slotStart, false) < 120) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel less than 2 hours before appointment.',
            ], 422);
        }

        $appointment->update(['status' => 'cancelled']);

        // Release slot capacity
        $slot->decrement('booked_count');
        $slot->update(['is_available' => true]);

        event(new AppointmentStatusChanged($appointment));

        return response()->json([
            'success' => true,
            'data'    => $appointment->load('slot.doctor'),
        ]);
    }

    // -------------------------------------------------------------------------
    // Admin methods
    // -------------------------------------------------------------------------

    /**
     * GET /api/admin/appointments
     * List all appointments with optional filters, paginated 15/page.
     * Requirements: 4.1
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $query = Appointment::with(['patient', 'slot', 'slot.doctor']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('doctor_id')) {
            $query->whereHas('slot', fn($q) => $q->where('doctor_id', $request->doctor_id));
        }

        if ($request->filled('date_from')) {
            $query->whereHas('slot', fn($q) => $q->whereDate('date', '>=', $request->date_from));
        }

        if ($request->filled('date_to')) {
            $query->whereHas('slot', fn($q) => $q->whereDate('date', '<=', $request->date_to));
        }

        $appointments = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => $appointments,
        ]);
    }

    /**
     * PATCH /api/admin/appointments/{id}/status
     * Update appointment status (confirmed, cancelled, completed).
     * Requirements: 4.2, 4.3, 4.4, 4.6
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
        ]);

        $appointment = Appointment::find($id);

        if (! $appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found.',
            ], 404);
        }

        $slot      = $appointment->slot;
        $newStatus = $request->status;

        if ($newStatus === 'confirmed') {
            if ($slot->booked_count >= $slot->max_capacity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Slot is at full capacity.',
                ], 422);
            }
        }

        if ($newStatus === 'cancelled') {
            $slot->decrement('booked_count');
            $slot->update(['is_available' => true]);
        }

        $appointment->update(['status' => $newStatus]);

        event(new AppointmentStatusChanged($appointment));

        return response()->json([
            'success' => true,
            'data'    => $appointment->load(['patient', 'slot', 'slot.doctor']),
        ]);
    }

    /**
     * GET /api/admin/statistics
     * Total bookings per day (last 30 days) and per doctor (non-cancelled).
     * Requirements: 4.5
     */
    public function statistics(Request $request): JsonResponse
    {
        $from = Carbon::now()->subDays(29)->startOfDay();

        $perDay = Appointment::select(
                DB::raw('DATE(slots.date) as date'),
                DB::raw('COUNT(appointments.id) as total')
            )
            ->join('slots', 'appointments.slot_id', '=', 'slots.id')
            ->where('appointments.status', '!=', 'cancelled')
            ->whereDate('slots.date', '>=', $from)
            ->groupBy(DB::raw('DATE(slots.date)'))
            ->orderBy('date', 'asc')
            ->get();

        $perDoctor = Appointment::select(
                'doctors.id as doctor_id',
                'doctors.name as doctor_name',
                DB::raw('COUNT(appointments.id) as total')
            )
            ->join('slots', 'appointments.slot_id', '=', 'slots.id')
            ->join('doctors', 'slots.doctor_id', '=', 'doctors.id')
            ->where('appointments.status', '!=', 'cancelled')
            ->groupBy('doctors.id', 'doctors.name')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'per_day'    => $perDay,
                'per_doctor' => $perDoctor,
            ],
        ]);
    }
}
