<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number', 'full_name', 'nisn',
        'date_of_birth', 'place_of_birth', 'gender',
        'address', 'parent_name', 'parent_phone', 'status',
        'ijazah_file', 'kk_file', 'akta_file',
    ];
}
