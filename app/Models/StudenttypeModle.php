<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
class StudenttypeModle extends Model
{
    //
    protected $table = 'studnettype';
    protected $fillable = ['name', 'status'];

    public function students()
    {
        return $this->hasMany(Student::class, 'studnettype_id');
    }
}
