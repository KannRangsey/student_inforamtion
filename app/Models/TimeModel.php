<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StudentModel;
class TimeModel extends Model
{
    //
    protected $table = 'time';

    protected $fillable = [
        'time',
        'status',
    ];
   
}
