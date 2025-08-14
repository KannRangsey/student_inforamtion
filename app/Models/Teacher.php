<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    //
    protected $table = 'teachers';
    protected $fillable = ['NameKH', 'NameEN', 'gender', 'dob', 'email', 'phone', 'image'];

}
