<?php

namespace Database\Seeders;

use App\Models\ConditionStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ConditionStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        ConditionStatus::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'name', 'name_mm'];
        $items = [
            [1, 'In Process', 'ဖြစ်စဉ်တွင်'],
            [2, 'Accept', 'လက်ခံ'],
            [3, 'Reply', 'အကြောင်းပြန်'],
            [4, 'Delete', 'ဖျက်'],
            [5, 'Send Back', 'ပြန်ပို့'],
            [6, 'Submit', 'တင်ပြ'],
            [7, 'Assign', 'တာဝန်ပေး'],
            [8, 'Reapply', 'ပြန်တင်ပြ']
        ];

        foreach ($items as $item){
            ConditionStatus::create(array_combine($columns, $item));
        }
    }
}
