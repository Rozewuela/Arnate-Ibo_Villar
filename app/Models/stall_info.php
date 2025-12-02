<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stall_info extends Model
{
     protected $table='stall_info';
     protected $fillable = [
        'firstname',
        'lastname',
        'phonenumber',
        'stallname',
        'email',
        'password',
        'picture_id'
     ];

}


