<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BankTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banks = [
            'Bank Central Asia (BCA)',
            'Bank Mandiri',
            'Bank Rakyat Indonesia (BRI)',
            'Bank Negara Indonesia (BNI)',
            'Bank Tabungan Negara (BTN)',
            'Bank CIMB Niaga',
            'Bank Danamon',
            'Bank Permata',
            'Bank Panin',
            'Bank Maybank Indonesia',
            'Bank Mega',
            'Bank BTPN',
            'Bank Syariah Indonesia (BSI)',
            'Bank OCBC NISP',
            'Bank Jago',
        ];

        foreach ($banks as $name) {
            Bank::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'image' => null, // bisa diisi path logo jika tersedia
            ]);
        }
    }
}
