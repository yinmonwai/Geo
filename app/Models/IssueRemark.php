<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueRemark extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function profile(){
        return $this->belongsTo(Profile::class);
    }

    public function issue(){
        return $this->belongsTo(Issue::class);
    }

    public function condition_status(){
        return $this->belongsTo(ConditionStatus::class);
    }
}
