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
            ContributionTypeEnum::capital()->value => [
                'capital a',
                'capital b',
            ],
            ContributionTypeEnum::noncapital()->value => [
                'noncapital c',
                'noncapital d',
                ],
        ];

        foreach ($types as $type => $names) {
            foreach ($names as $name) {
                CapitalType::create([
                    'type' => $type,
                    'name' => "Contribution $name",
                ]);
            }
        }
    }
}
