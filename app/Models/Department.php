<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = [
        'dept_name',
        'dept_head',
        'dept_faculty',
        'dept_email',
        'dept_contact',
        'dept_description',
    ];

    public $timestamps = true;
}
