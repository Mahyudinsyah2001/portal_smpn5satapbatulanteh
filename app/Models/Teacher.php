<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nip', 'nuptk', 'phone',
        'gender', 'address', 'subject_specialty',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
