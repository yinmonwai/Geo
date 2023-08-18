<?php

namespace Database\Seeders;

use App\Models\LabourType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class LabourTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        LabourType::truncate();
        Schema::enableForeignKeyConstraints();
        $columns = ['id', 'name', 'name_mm'];

        $items = [
            [1, 'Foreign Technician / Skilled Labour', 'နိုင်ငံခြားသားပညာရှင်'],
            [2, 'Director', 'ဒါရိုက်တာ'],
            [3, 'Dependant', 'မှီခို'],
        ];

        foreach ($items as $item) {
            LabourType::create(array_combine($columns, $item));
        }
    }
}
