<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = ['subject'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_subjects');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function delays(): HasMany
    {
        return $this->hasMany(Delay::class);
    }
}
