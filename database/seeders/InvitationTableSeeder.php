<?php

namespace Database\Seeders;

use App\Models\Invitation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvitationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Invitation::create([
            'title' => 'Aqiqah Anak Pertama',
            'name' => 'Muhammad Ali',
            'event_date' => '2025-12-20',
            'event_time' => '10:00:00',
            'location' => 'Jl. Melati No. 10, Pekanbaru',
            'message' => 'Dengan penuh syukur kami mengundang Anda untuk menghadiri acara aqiqah anak kami.',
        ]);
    }
}
