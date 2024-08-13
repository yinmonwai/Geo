<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Schema::disableForeignKeyConstraints();
        // Country::truncate();
        // Schema::enableForeignKeyConstraints();

        // $all = getcsv(__DIR__.'/countries.csv');
        // foreach ($all as [$result]) {
        //     Country::firstOrCreate(['name' => $result]);
        // }
        // Country::create([
        //     'name' => 'Seychelles',
        // ]);

        // Country::create([
        //     'name' => 'Hong Kong',
        // ]);

        Country::where('id', 196)->update([
            'name' => 'Hong Kong (S.A.R)',
        ]);

        Country::where('id', 28)->update([
            'name' => 'Myanmar',
        ]);
    }
}
