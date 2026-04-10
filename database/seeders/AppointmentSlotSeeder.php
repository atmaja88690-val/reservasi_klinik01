<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AppointmentSlot;

class AppointmentSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AppointmentSlot::truncate();

	AppointmentSlot::insert([
	    ['slot' => '08:00'],
	    ['slot' => '09:00'],
	    ['slot' => '10:00'],
	    ['slot' => '11:00'],
	    ['slot' => '13:00'],
	    ['slot' => '14:00'],
	    ['slot' => '15:00'],
	    ['slot' => '16:00'],
	]);
    }
}
