<?php

namespace Database\Seeders;

use App\Models\Businesszone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Businesszone::create([
            'name' => 'South Dagon Ywar Thar Gyi Industrial Zone (Big)',
            'name_mm' => 'ဒဂုံတောင်ရွာသာကြီးစက်မှုဇုန်(အကြီး)',
            'region_id' => 13,
        ]);
    }
}
