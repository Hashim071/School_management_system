<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicSession;
use Carbon\Carbon;

class AcademicSessionSeeder extends Seeder
{
    public function run()
    {
        AcademicSession::create([
            'session_name' => '2025-2026',
            'start_date' => Carbon::create(2025, 1, 1),
            'end_date' => Carbon::create(2026, 12, 31),
        ]);

        AcademicSession::create([
            'session_name' => '2026-2027',
            'start_date' => Carbon::create(2026, 1, 1),
            'end_date' => Carbon::create(2027, 12, 31),
        ]);
    }
}
