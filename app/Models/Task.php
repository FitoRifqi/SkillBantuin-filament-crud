<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'location',
        'reward',
        'status',
        'deadline',
    ];

    public function volunteers(): HasMany
    {
        return $this->hasMany(Volunteer::class);
    }
}