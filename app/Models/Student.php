<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    public function registrant(): BelongsTo
    {
        return $this->belongsTo(Registrant::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function termins(): BelongsToMany
    {
        return $this->belongsToMany(Termin::class);
    }

    public function student_termins(): HasMany
    {
        return $this->hasMany(StudentTermin::class);
    }

    public function student_scores(): HasMany
    {
        return $this->hasMany(StudentScore::class);
    }
}
