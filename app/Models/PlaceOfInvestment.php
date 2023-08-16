<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaceOfInvestment extends Model
{
    use HasFactory;

    protected $guarded = [];

    // profile
    public function profile () {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    // industrial zone
    public function industrial_zone() {
        return $this->belongsTo(Businesszone::class, 'industrial_zone_id');
    }

    // status
    public function status () {
        return $this->belongsTo(Status::class, 'status_id');
    }

    // region
    public function region () {
        return $this->belongsTo(Region::class, 'region_id');
    }

    // district
    public function district () {
        return $this->belongsTo(District::class, 'district_id');
    }

    // township
    public function township() {
        return $this->belongsTo(Township::class, 'township_id');
    }
}
