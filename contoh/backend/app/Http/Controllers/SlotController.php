<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    /**
     * GET /api/slots
     * List available slots, filterable by doctor_id and date range, paginated 15/page.
     * Requirements: 2.5
     */
    public function index(Request $request): JsonResponse
    {
        $query = Slot::with('doctor')->where('is_available', true);

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->integer('doctor_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->input('date_to'));
        }

        $slots = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => $slots,
        ]);
    }

    /**
     * POST /api/admin/slots
     * Create a new slot.
     * Requirements: 2.2
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id'    => 'required|integer|exists:doctors,id',
            'date'         => 'required|date|after_or_equal:today',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i|after:start_time',
            'max_capacity' => 'required|integer|min:1',
        ]);

        $validated['booked_count'] = 0;
        $validated['is_available'] = true;

        $slot = Slot::create($validated);

        return response()->json([
            'success' => true,
            'data'    => $slot->load('doctor'),
        ], 201);
    }

    /**
     * PUT /api/admin/slots/{id}
     * Update a slot and recalculate availability.
     * Requirements: 2.2, 2.3
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $slot = Slot::find($id);

        if (!$slot) {
            return response()->json([
                'success' => false,
                'message' => 'Slot not found.',
            ], 404);
        }

        $validated = $request->validate([
            'doctor_id'    => 'sometimes|integer|exists:doctors,id',
            'date'         => 'sometimes|date|after_or_equal:today',
            'start_time'   => 'sometimes|date_format:H:i',
            'end_time'     => 'sometimes|date_format:H:i|after:start_time',
            'max_capacity' => 'sometimes|integer|min:1',
        ]);

        $slot->update($validated);

        // Recalculate availability: mark unavailable if fully booked
        $slot->is_available = $slot->booked_count < $slot->max_capacity;
        $slot->save();

        return response()->json([
            'success' => true,
            'data'    => $slot->load('doctor'),
        ]);
    }

    /**
     * DELETE /api/admin/slots/{id}
     * Delete a slot.
     * Requirements: 2.2
     */
    public function destroy(int $id): JsonResponse
    {
        $slot = Slot::find($id);

        if (!$slot) {
            return response()->json([
                'success' => false,
                'message' => 'Slot not found.',
            ], 404);
        }

        $slot->delete();

        return response()->json([
            'success' => true,
            'data'    => null,
        ]);
    }
}
