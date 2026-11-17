<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Level;

class LevelController extends Controller
{
    // عرض جميع المستويات (A1, A2, B1, etc.)
    public function index()
    {
        // جلب جميع المستويات مرتبة حسب الكود
        $levels = Level::orderBy('code')->get();

        return response()->json([
            'message' => 'Levels retrieved successfully',
            'data' => $levels
        ], 200);
    }
}