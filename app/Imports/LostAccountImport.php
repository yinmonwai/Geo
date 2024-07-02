<?php

namespace App\Imports;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LostAccountImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        Log::info('CSV Row Data: ', $row);
        $user = User::create([
            'name' => 'User_'.Str::random(5),
            'email' => Str::random(5).'@gmail.com',
            'password' => bcrypt('123'),
            'active' => true,
        ]);

        $form_of_investment = null;
        if ($row['form_of_investment'] == 'Wholly Myanmar Citizen Investment') {
            $form_of_investment = 1;
        } else if ($row['form_of_investment'] == 'Wholly Foreign Owned') {
            $form_of_investment = 2;
        } else if ($row['form_of_investment'] == 'Myanmar Citizen Investment') {
            $form_of_investment = 3;
        } else {
            $form_of_investment = 4;
        }

        $permit_type = null;
        if ($row['permit_type'] == 'Myanmar Investment Commission (MIC) Permit'){
            $permit_type = 1;
        } else {
            $permit_type = 16;
        }

        Profile::create([
            'company_name' => $row['company_name'],
            'form_of_invest_id' => $form_of_investment,
            'permit_no' => $row['permit_no'],
            'permit_date' => $row['permit_date'],
            'permit_type_id' => $permit_type,
            'user_id' => $user->id,
            'company_reg_no' => $row['company_registration_no'],
        ]);
    }
}
