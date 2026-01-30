<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConcertSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('concerts')->insert([
            [
                'title' => 'AMIKOM Music Festival',
                'artist' => 'Hindia',
                'date' => '2026-03-20',
                'location' => 'Auditorium AMIKOM',
                'price' => 75000,
                'quota' => 500,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Purple Night Concert',
                'artist' => 'Pamungkas',
                'date' => '2026-04-10',
                'location' => 'Lapangan AMIKOM',
                'price' => 100000,
                'quota' => 800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
