<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * GET /api/appointments  [auth:sanctum]
     * Return all appointments with related user and service.
     */
    public function index(): JsonResponse
    {
        return response()->json(Appointment::with(['user', 'service'])->get(), 200);
    }

    /**
     * POST /api/appointments  [auth:sanctum]
     * Create a new appointment.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'user_id'    => 'required',
                'service_id' => 'required',
                'date'       => 'required',
                'time_slot'  => 'required',
                'user_name'  => 'required',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        try {
            $appointment = Appointment::create($validated);

            return response()->json($appointment, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Internal server error'], 500);
        }
    }
}
