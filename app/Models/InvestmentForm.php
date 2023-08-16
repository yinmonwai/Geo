<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentForm extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function investment() {
        return $this->belongsTo(FormOfInvest::class, 'investment_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
