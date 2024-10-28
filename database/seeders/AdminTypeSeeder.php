<?php

namespace Database\Seeders;

use App\Models\AdminType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AdminTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        AdminType::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'name'];
        $items = [
            [1, 'DD'],
            [2, 'Director'],
            [3, 'Guest'],
            [4, 'AD'],
            [5, 'SO'],
            [6, 'DSO'],
        ];

        foreach ($items as $item) {
            AdminType::create(array_combine($columns, $item));
        }
    }
}
