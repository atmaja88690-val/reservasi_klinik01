<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'title'          => 'Cek Kesehatan Lengkap',
                'subtitle'       => 'Paket medical check-up terlengkap untuk Anda dan keluarga',
                'cta'            => 'Pesan Sekarang',
                'original_price' => 'Rp 500.000',
                'discount_price' => 'Rp 299.000',
                'note'           => 'Hemat 40%',
                'image'          => '',
                'color'          => '#0077B6',
            ],
            [
                'title'          => 'Konsultasi Dokter Online',
                'subtitle'       => 'Konsultasi dengan dokter spesialis kapan saja dan di mana saja',
                'cta'            => 'Konsultasi',
                'original_price' => 'Rp 150.000',
                'discount_price' => 'Rp 75.000',
                'note'           => 'Hemat 50%',
                'image'          => '',
                'color'          => '#023E8A',
            ],
            [
                'title'          => 'Vaksinasi & Imunisasi',
                'subtitle'       => 'Lindungi diri dan keluarga dengan program vaksinasi lengkap',
                'cta'            => 'Daftar Sekarang',
                'original_price' => 'Rp 200.000',
                'discount_price' => 'Rp 120.000',
                'note'           => 'Hemat 40%',
                'image'          => '',
                'color'          => '#0096C7',
            ],
        ];

        foreach ($banners as $banner) {
            \App\Models\Banner::updateOrCreate(
                ['title' => $banner['title']],
                $banner
            );
        }
    }
}
