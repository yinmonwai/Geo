<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('townships')->truncate();
        DB::table('districts')->truncate();
        DB::table('regions')->truncate();
        DB::table('businesszones')->truncate();

        Schema::enableForeignKeyConstraints();

        $all = getcsv(__DIR__.'/regions.csv');
        array_shift($all);
        $get = fn ($n) => collect(getcsv(__DIR__.'/'.$n.'_translation.csv'))->mapWithKeys(fn ($v) => [$v[0] => $v[1]]);
        $translations = collect(['regions', 'districts', 'townships'])->mapWithKeys(fn ($n) => [$n => $get($n)]);
        $t = fn ($k, $r) => Str::of($translations->get($r)->get($k))->trim() ?? $k;

        $keyed_zones = json_decode(file_get_contents(__DIR__.'/business_zones.json'));

        DB::transaction(function () use ($all, $keyed_zones, $t) {
            foreach ($all as $key => [, $region_name, $district_name, $township_name]) {
                printf("seed: %s\n", implode(' | ', [$key, $region_name, $district_name, $township_name]));

                if (! $region_name) {
                    continue;
                }
                $region = Region::updateOrCreate(
                    ['name_mm' => $region_name],
                    ['name' => $t($region_name, 'regions')],
                );

                foreach ($keyed_zones?->$region_name ?? [] as $zone) {
                    $region->business_zones()->updateOrCreate(
                        ['name_mm' => $zone->nameMM],
                        ['name' => $zone->name],
                    );
                }

                if (! $district_name) {
                    continue;
                }
                $district = $region->districts()->updateOrCreate(
                    ['name_mm' => $district_name],
                    ['name' => $t($district_name, 'districts')],
                );

                if (! $township_name) {
                    continue;
                }
                $township = $district->townships()->updateOrCreate(
                    ['name_mm' => $township_name],
                    ['name' => $t($township_name, 'townships')],
                );
            }
        });
    }
}
