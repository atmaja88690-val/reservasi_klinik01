<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\JsonResponse;

class BannerController extends Controller
{
    /**
     * GET /api/banners
     * Return all banners.
     */
    public function index(): JsonResponse
    {
        return response()->json(Banner::all(), 200);
    }
}
