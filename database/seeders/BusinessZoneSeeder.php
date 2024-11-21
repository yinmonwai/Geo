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
        // Businesszone::create([
        //     'name' => 'Other Zone',
        //     'name_mm' => 'အခြား စက်မှုဇုန်',
        //     'region_id' => 13,
        // ]);

        Businesszone::where('id', 64)->update(['name_mm' => 'ရန်ကုန်စက်မှုဇုန်',]);
    }
}
