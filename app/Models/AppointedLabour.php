<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointedLabour extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function profile(){
        return $this->hasOne(Profile::class, 'id', 'profile_id');
    }

    public function honorific(){
        return $this->hasOne(Honorific::class, 'id', 'honorific_id');
    }

    public function labourType() {
        return $this->belongsTo(LabourType::class, 'labourtype_id');
    }
}
