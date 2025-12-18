<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentTermin extends Model
{
    use SoftDeletes;

    protected $table = 'student_termins';
    protected $appends = ['record_title'];

    public function getRecordTitleAttribute()
    {
        return $this->student?->registrant?->name
            ? $this->student->registrant->name
            : 'Student Record';
    }

    public function termin(): BelongsTo
    {
        return $this->belongsTo(Termin::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function registrant(): BelongsTo
    {
        return $this->belongsTo(Registrant::class);
    }
}
