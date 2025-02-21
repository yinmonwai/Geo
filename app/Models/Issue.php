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

    public function submitted_admin() {
        return $this->belongsTo(User::class, 'submitted_admin_id', 'id');
    }

    public function assign_by() {
        return $this->belongsTo(User::class, 'assign_by_id', 'id');
    }

    public function sent_back_admin() {
        return $this->belongsTo(User::class, 'sent_back_admin_id', 'id');
    }

    public function reapply_admin () {
        return $this->belongsTo(User::class, 'reapply_admin_id', 'id');
    }
}
