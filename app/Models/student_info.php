<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student_info extends Model
{
    protected $table='student_info';
    protected $fillable = [
        'students_id',
        'firstname',
        'lastname',
        'email',
        'password'
        
];
}

 
