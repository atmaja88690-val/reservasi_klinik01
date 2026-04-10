<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name'        => 'Lab\nDarah',
                'icon'        => 'microscope',
                'route'       => '/service/lab-darah',
                'description' => 'Pemeriksaan laboratorium darah lengkap untuk mendeteksi berbagai kondisi kesehatan.',
                'price'       => 150000,
            ],
            [
                'name'        => 'Tes\nUrine',
                'icon'        => 'test_tube',
                'route'       => '/service/tes-urine',
                'description' => 'Analisis urine untuk mendeteksi infeksi, diabetes, dan gangguan ginjal.',
                'price'       => 75000,
            ],
            [
                'name'        => 'Infus\n& Terapi',
                'icon'        => 'iv_bag',
                'route'       => '/service/infus-terapi',
                'description' => 'Layanan infus dan terapi cairan untuk pemulihan dan peningkatan stamina.',
                'price'       => 200000,
            ],
            [
                'name'        => 'Booking\nDokter',
                'icon'        => 'calendar',
                'route'       => '/service/booking-dokter',
                'description' => 'Buat janji temu dengan dokter spesialis pilihan Anda.',
                'price'       => 100000,
            ],
            [
                'name'        => 'Konsultasi\nChat',
                'icon'        => 'chat',
                'route'       => '/service/konsultasi-chat',
                'description' => 'Konsultasi kesehatan melalui chat dengan tenaga medis berpengalaman.',
                'price'       => 50000,
            ],
            [
                'name'        => 'Rekam\nMedis',
                'icon'        => 'book',
                'route'       => '/service/rekam-medis',
                'description' => 'Akses dan kelola rekam medis Anda secara digital.',
                'price'       => 0,
            ],
            [
                'name'        => 'Paket\nKeluarga',
                'icon'        => 'grid',
                'route'       => '/service/paket-keluarga',
                'description' => 'Paket layanan kesehatan lengkap untuk seluruh anggota keluarga.',
                'price'       => 500000,
            ],
            [
                'name'        => 'Semua\nLayanan',
                'icon'        => 'grid',
                'route'       => '/service/semua-layanan',
                'description' => 'Lihat semua layanan kesehatan yang tersedia di klinik kami.',
                'price'       => 0,
            ],
        ];

        foreach ($services as $service) {
            \App\Models\Service::updateOrCreate(
                ['route' => $service['route']],
                $service
            );
        }
    }
}
