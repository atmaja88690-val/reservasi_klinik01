<?php

namespace App\Http\Controllers;

use App\Models\AppointmentSlot;
use Illuminate\Http\JsonResponse;

class AppointmentSlotController extends Controller
{
    /**
     * GET /api/appointment-slots
     * Return all appointment slot strings.
     */
    public function index(): JsonResponse
    {
        return response()->json(['slots' => AppointmentSlot::pluck('slot')], 200);
    }
}
