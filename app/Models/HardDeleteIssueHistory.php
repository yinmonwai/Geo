<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HardDeleteIssueHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function deletedBy() {
        return $this->belongsTo(User::class, 'delete_by_id', 'id');
    }

}
