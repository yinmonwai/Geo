<?php

namespace App\Models;

use App\Enums\ContributionTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'profile_id',
    ];

    protected $casts = [
        'type' => ContributionTypeEnum::class,
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
