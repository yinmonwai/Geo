<?php

namespace Database\Seeders;

use App\Models\Honorific;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HonorificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Honorific::truncate();
        $columns = ['id', 'name'];
        $items = [
            [1, 'MR.'],
            [2, 'MRS.'],
            [3, 'MS.'],
        ];
        foreach ($items as $item) {
            Honorific::create(array_combine($columns, $item));
        }
    }
}
