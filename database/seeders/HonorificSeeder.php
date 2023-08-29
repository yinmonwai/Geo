<?php

namespace Database\Seeders;

use App\Models\Honorific;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class HonorificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Honorific::truncate();
        Schema::enableForeignKeyConstraints();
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
