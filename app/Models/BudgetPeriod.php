<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'from',
        'to',
        'profile_id',
    ];

    protected $casts = [
        'from' => 'date',
        'to' => 'date',
    ];

    protected $appends = [
        'name',
    ];

    public function name(): Attribute
    {
        return Attribute::get(fn () => collect($this->only(['from', 'to']))->filter()->join('-'));
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function capital_attach(){
        return $this->belongsTo(CapitalAttach::class);
    }
}
