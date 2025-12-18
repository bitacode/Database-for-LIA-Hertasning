<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Termin extends Model
{
    use SoftDeletes;
    
    public function student(): BelongsToMany
    {
        return $this->belongsToMany(Student::class);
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
