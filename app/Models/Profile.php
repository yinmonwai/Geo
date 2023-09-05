<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Profile extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'geolocation' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sector()
    {
        return $this->hasOne(Sector::class, 'id', 'sector_id');
    }

    public function country()
    {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    public function region()
    {
        return $this->hasOne(Region::class, 'id', 'region_id');
        // return DB::table('regions')->whereColumn('regions.id', '=', 'profiles.region_id')->first();
    }

    public function districts()
    {
        return $this->hasOne(District::class, 'id', 'district_id');
    }

    public function townships()
    {
        return $this->hasOne(Township::class, 'id', 'township_id');
    }

    public function landtype()
    {
        return $this->hasOne(Landtype::class, 'id', 'landtype_id');
    }

    public function businesszone()
    {
        return $this->hasOne(Businesszone::class, 'id', 'businesszone_id');
    }

    public function commercial_country()
    {
        return $this->hasOne(Country::class, 'id', 'commercial_country_id');
    }

    public function currency()
    {
        return $this->hasOne(Currency::class, 'id', 'currency_id');
    }

    public function permit_type()
    {
        return $this->hasOne(PermitType::class, 'id', 'permit_type_id');
    }

    public function form_of_invest()
    {
        return $this->hasOne(FormOfInvest::class, 'id', 'form_of_invest_id');
    }

    public function capital_types()
    {
        return $this->hasMany(CapitalType::class);
    }

    public function all_capital_types()
    {
        return $this->capital_types()->orWhereNull('profile_id');
    }

    public function budget_periods()
    {
        return $this->hasMany(BudgetPeriod::class);
    }

    public function capitals()
    {
        return $this->hasMany(Capital::class);
    }

    public function hr_manager()
    {
        return $this->hasMany(HrManager::class);
    }

    public function investment_form () {
        return $this->hasOne(InvestmentForm::class, 'profile_id');
    }

    public function share_holder() {
        return $this->hasOne(Shareholder::class, 'profile_id');
    }

    public function terminate_company() {
        return $this->hasOne(TerminateList::class, 'profile_id');
    }
}
