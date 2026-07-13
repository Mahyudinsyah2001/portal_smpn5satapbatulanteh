<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassDiscussion extends Model
{
    protected $guarded = [];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
