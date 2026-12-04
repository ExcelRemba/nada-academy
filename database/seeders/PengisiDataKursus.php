<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengisiDataKursus extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Piano',
                'category' => 'Piano',
                'description' => 'Belajar memainkan piano dari dasar hingga mahir.',
                'instructor' => 'Instruktur Piano',
                'level' => 'Pemula',
                'duration' => 60,
                'price' => 250000,
            ],
            [
                'name' => 'Gitar Akustik',
                'category' => 'Gitar',
                'description' => 'Belajar teknik dasar dan memainkan lagu dengan gitar akustik.',
                'instructor' => 'Instruktur Gitar',
                'level' => 'Pemula',
                'duration' => 60,
                'price' => 150000,
            ],
            [
                'name' => 'Gitar Elektrik',
                'category' => 'Gitar',
                'description' => 'Belajar teknik gitar elektrik, chord, dan melodi.',
                'instructor' => 'Instruktur Gitar',
                'level' => 'Menengah',
                'duration' => 60,
                'price' => 175000,
            ],
            [
                'name' => 'Drum',
                'category' => 'Perkusi',
                'description' => 'Belajar ritme, koordinasi tangan dan kaki, serta teknik bermain drum.',
                'instructor' => 'Instruktur Drum',
                'level' => 'Pemula',
                'duration' => 60,
                'price' => 200000,
            ],
            [
                'name' => 'Biola',
                'category' => 'Gesek',
                'description' => 'Belajar memegang biola, teknik gesekan, dan memainkan melodi.',
                'instructor' => 'Instruktur Biola',
                'level' => 'Pemula',
                'duration' => 60,
                'price' => 200000,
            ],
            [
                'name' => 'Keyboard',
                'category' => 'Keyboard',
                'description' => 'Belajar memainkan keyboard dan memahami dasar musik.',
                'instructor' => 'Instruktur Keyboard',
                'level' => 'Pemula',
                'duration' => 60,
                'price' => 175000,
            ],
            [
                'name' => 'Bass',
                'category' => 'Bass',
                'description' => 'Belajar teknik dasar bass dan membangun fondasi ritme musik.',
                'instructor' => 'Instruktur Bass',
                'level' => 'Pemula',
                'duration' => 60,
                'price' => 175000,
            ],
        ];

        foreach ($courses as $course) {
            DB::table('courses')->updateOrInsert(
                ['name' => $course['name']],
                array_merge($course, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
