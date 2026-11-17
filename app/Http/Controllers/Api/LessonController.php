<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    // عرض جميع دروس مستوى معين
    public function index(Request $request)
    {
        // التحقق من أن المستخدم أرسل رقم المستوى (level_id)
        $request->validate([
            'level_id' => 'required|exists:levels,id'
        ]);

        // جلب الدروس النشطة فقط التي تنتمي لهذا المستوى
        $lessons = Lesson::where('level_id', $request->level_id)
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();

        return response()->json([
            'message' => 'Lessons retrieved successfully',
            'data' => $lessons
        ], 200);
    }

    // عرض تفاصيل درس واحد مع أسئلته
    public function show($id)
    {
        // جلب الدرس مع الأسئلة المرتبطة به
        $lesson = Lesson::with('questions')->find($id);

        if (!$lesson) {
            return response()->json([
                'message' => 'Lesson not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Lesson details retrieved successfully',
            'data' => $lesson
        ], 200);
    }
}