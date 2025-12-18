<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use SoftDeletes;
    
    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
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
