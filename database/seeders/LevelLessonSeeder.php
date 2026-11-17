<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LevelLessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Level::create([
            'code' => 'A1',
            'name' => 'Beginner',
            'description' => 'مبتدئ'
        ]);

        \App\Models\Level::create([
            'code' => 'A2',
            'name' => 'Elementary',
            'description' => 'ما قبل المتوسط'
        ]);

        \App\Models\Lesson::create([
            'level_id' => 1,
            'title' => 'Greetings',
            'type' => 'vocabulary',
            'content' => 'Hello!',
            'order_index' => 1
        ]);
    }
}
