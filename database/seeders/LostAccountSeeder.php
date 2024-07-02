<?php

namespace Database\Seeders;

use App\Imports\LostAccountImport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;

class LostAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Excel::import(new LostAccountImport, public_path('data/company_report 1.csv'));
    }
}
