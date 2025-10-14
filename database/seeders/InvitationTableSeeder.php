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
       $invitation = Invitation::create([
            'title' => 'Aqiqah Anak Pertama',
            'name' => 'Muhammad Ali',
            'event_date' => '2025-12-20',
            'event_time' => '10:00:00',
            'location' => 'Jl. Melati No. 10, Pekanbaru',
            'google_maps_embed' => '<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" style="border:0;" allowfullscreen loading="lazy"></iframe>',
            'message' => 'Dengan penuh syukur kami mengundang Anda untuk menghadiri acara aqiqah anak kami.',
            'thankyou_message' => 'Dengan penuh syukur kami mengundang Anda untuk menghadiri acara aqiqah anak kami.',
            'song' => 'lagu.mp3',
        ]);

        // Tambahkan cover
        $invitation
            ->addMedia(public_path('seed/cover.jpg'))
            ->toMediaCollection('cover');

        // Tambahkan galeri (banyak gambar)
        $galleryImages = [
            public_path('seed/gallery1.jpg'),
            public_path('seed/gallery2.jpg'),
            public_path('seed/gallery3.jpg'),
        ];

        foreach ($galleryImages as $image) {
            $invitation
                ->addMedia($image)
                ->toMediaCollection('gallery');
        }

        // Tambahkan lagu
        $invitation
            ->addMedia(public_path('seed/lagu.mp3'))
            ->toMediaCollection('songs');
    }
}
