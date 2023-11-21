<?php

namespace Database\Seeders;

use App\Models\AdminType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AdminType::create([
            'name' => 'CO'
        ]);
    }
}
