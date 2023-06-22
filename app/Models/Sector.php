<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'name_mm', 'icon'];

    public function profiles(){
        return $this->hasMany(Profile::class, 'sector_id', 'id');
    }
    protected function iconPath(): Attribute
    {
        if ($this->icon) {
            return Attribute::make(
                get: fn () => asset('/storage/'.$this->icon),
            );
        }
    }
}
