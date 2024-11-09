<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            CountrySeeder::class,
            CurrencySeeder::class,
            FormOfInvestSeeder::class,
            PermitTypeSeeder::class,
            RegionSeeder::class,
            SectorSeeder::class,
            // UserdataSeeder::class,
            AdminTypeSeeder::class,
            UserSeeder::class,
            NationalitySeeder::class,
            LandtypeSeeder::class,
            CapitalTypeSeeder::class,
            StatusSeeder::class,
            LabourTypeSeeder::class,
            HonorificSeeder::class,
            ConditionStatusSeeder::class,
            BusinessZoneSeeder::class,
        ]);
    }
}
