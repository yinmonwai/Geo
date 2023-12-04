<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function profile(){
        return $this->belongsTo(Profile::class);
    }

    public function condition_status() {
        return $this->belongsTo(ConditionStatus::class);
    }

    public function case_officer() {
        return $this->belongsTo(User::class, 'case_officer_id', 'id');
    }
}
