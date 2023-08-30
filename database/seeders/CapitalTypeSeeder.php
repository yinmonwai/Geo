<?php

namespace Database\Seeders;

use App\Enums\ContributionTypeEnum;
use App\Models\CapitalType;
use Illuminate\Database\Seeder;

class CapitalTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [

            ContributionTypeEnum::noncapital()->value => [
                'Machinery Equipment (To be imported)',
                'Construction Materials (To be imported)',
                'Vehicle (To be imported)',
                ],
            ContributionTypeEnum::capital()->value => [
                'Cash',
                'Machinery Equipment (Local Purchased)',
                'Factory Accessories (Local Purchased)',
                'Furniture and Office Equipments (Local Purchased)',
                'Vehicle (Local Purchased)',
                'Building Construction Costs/ Rennovation Costs',
            ],
        ];

        foreach ($types as $type => $names) {
            foreach ($names as $name) {
                CapitalType::create([
                    'type' => $type,
                    'name' => $name,
                ]);
            }
        }
    }
}
