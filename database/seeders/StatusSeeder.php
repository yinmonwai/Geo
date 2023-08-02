<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Status::truncate();
        $columns = ['id', 'name', 'name_mm'];

        $items = [
            [1, 'As Per Proposal', 'မူလ'],
            [2, 'First Time', 'ပထမအကြိမ်'],
            [3, 'Second Time', 'ဒုတိယအအကြိမ်'],
            [4, 'Another Extension', 'ထပ်တိုး'],
        ];

        foreach ($items as $item) {
            Status::create(array_combine($columns, $item));
        }
    }
}
