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
        'from' => 'date:Y-m',
        'to' => 'date:Y-m',
    ];

    protected $appends = [
        'name',
    ];

    public function name(): Attribute
    {
        return Attribute::get(fn () => collect($this->only(['from', 'to']))->/* map->year-> */ join('-'));
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
