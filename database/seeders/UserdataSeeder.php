<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Sector;
use App\Models\Userdata;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use NumberFormatter;

class UserdataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Userdata::truncate();
        $all = getcsv(__DIR__ . '/GeolocationUserData.csv');
        array_shift($all);
        array_shift($all);
        foreach ($all as $key => $data) {
            preg_match('/\((.*?)\)/', $data[2], $matches);
            if (isset($matches[1])) {
                $permitDate = $matches[1];
            }

            $permitDate = preg_replace('/[^\x{1040}-\x{1049}]/u', '-', trim($permitDate));

            $expData = collect(explode('-',$permitDate))->map(fn ($v) => (int) $this->convertMyanmarToEnglishNumber($v))->reverse()->join('-');
            $expData = Date::parse($expData)->format('Y-m-d');

            if($data[1]){
                $userData = Userdata::create([
                    'company_name' => $data[1],
                    'permit_no' => $data[2],
                    'permit_date' => $expData,
                    // 'type' => $data[3],//boolen for type
                    'businesstype_detail' => $data[4],
                    'business_location' => $data[5],
                    'total_invest_amount' => $this->convertMyanmarToEnglishNumber($data[6]),
                    'labour_local' => $this->convertMyanmarToEnglishNumber($data[7]),
                    'labour_foreign' => $this->convertMyanmarToEnglishNumber($data[8]),
                    'investment_period' => $this->convertMyanmarToEnglishNumber($data[9]),
                    'country_id' => Country::where('name',$data[10])->value('id'),
                    'company_reg_no' => $data[12],
                    'sector_id' => Sector::where('name',$data[13])->value('id'),
                    'land_area' => $data[14],
                    'geolocation' => explode(',',$data[15]),
                    'investor_name' => $data[16],
                ]);
            }
        }
    }
    public function convertMyanmarToEnglishNumber($myanmarNumber)
    {
        $formatter = new NumberFormatter('en', NumberFormatter::DECIMAL);
        $formatter->setTextAttribute(NumberFormatter::LENIENT_PARSE, "true");
        return $formatter->parse($myanmarNumber);
    }

}
