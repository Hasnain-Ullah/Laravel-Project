<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyRecord extends Model
{
    protected $table = 'faculty_records';

    protected $fillable = [
        'faculty_name',
        'faculty_gender',
        'faculty_department',
        'faculty_email',
        'password',
        'faculty_contact_number',
        'assign_courses',
        'faculty_level',
    ];
    public $timestamps = true;   
}
