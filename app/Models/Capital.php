<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capital extends Model
{
    use HasFactory;

    protected $fillable = [
        'capital_type_id',
        'profile_id',
        'is_proposal',
        'budget_period_id',
        'amount',
        'amount_mmk'
    ];

    protected $casts = [
        'amount' => 'float',
        'amount_mmk' => 'float',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function capital_type()
    {
        return $this->belongsTo(CapitalType::class, 'capital_type_id');
    }
}
