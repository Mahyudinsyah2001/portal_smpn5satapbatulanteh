<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubmission extends Model
{
    protected $guarded = [];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Use updated_at as submitted_at alias since migrations don't have submitted_at column.
     */
    public function getSubmittedAtAttribute()
    {
        return $this->updated_at;
    }
}
