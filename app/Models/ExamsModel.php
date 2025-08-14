<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamsModel extends Model
{
    //
    protected $table = 'exams';
    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'status', 'created_at', 'updated_at'];
}
