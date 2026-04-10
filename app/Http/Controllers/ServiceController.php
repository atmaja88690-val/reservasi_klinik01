<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    /**
     * GET /api/services
     * Return all services.
     */
    public function index(): JsonResponse
    {
        return response()->json(Service::all(), 200);
    }
}
