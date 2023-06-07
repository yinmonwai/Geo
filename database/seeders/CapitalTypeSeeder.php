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
            ContributionTypeEnum::cash()->value => ['cash a', 'cash b'],
            ContributionTypeEnum::kind()->value => ['kind c', 'kind d'],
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
