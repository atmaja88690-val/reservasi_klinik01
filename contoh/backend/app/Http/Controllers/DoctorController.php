<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DoctorController extends Controller
{
    /**
     * GET /api/admin/doctors
     * List all doctors, paginated (15 per page).
     */
    public function index()
    {
        $doctors = Doctor::paginate(15);

        return response()->json([
            'success' => true,
            'data'    => $doctors,
        ]);
    }

    /**
     * POST /api/admin/doctors
     * Create a new doctor.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'contact'        => 'required|string|max:255',
        ]);

        $doctor = Doctor::create($validated);

        return response()->json([
            'success' => true,
            'data'    => $doctor,
        ], 201);
    }

    /**
     * PUT /api/admin/doctors/{id}
     * Update an existing doctor.
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Doctor not found.',
            ], 404);
        }

        $validated = $request->validate([
            'name'           => 'sometimes|required|string|max:255',
            'specialization' => 'sometimes|required|string|max:255',
            'contact'        => 'sometimes|required|string|max:255',
        ]);

        $doctor->update($validated);

        return response()->json([
            'success' => true,
            'data'    => $doctor,
        ]);
    }

    /**
     * DELETE /api/admin/doctors/{id}
     * Delete a doctor. Returns 409 if the doctor has future active appointments.
     */
    public function destroy($id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Doctor not found.',
            ], 404);
        }

        $hasFutureAppointments = $doctor->appointments()
            ->whereHas('slot', function ($query) {
                $query->whereDate('date', '>=', Carbon::today());
            })
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($hasFutureAppointments) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete doctor with active future appointments.',
            ], 409);
        }

        $doctor->delete();

        return response()->json([
            'success' => true,
            'data'    => null,
        ]);
    }
}
