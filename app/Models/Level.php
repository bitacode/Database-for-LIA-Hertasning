<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Level extends Model
{
    use SoftDeletes;
    
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function registrants(): HasMany
    {
        return $this->hasMany(Registrant::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
