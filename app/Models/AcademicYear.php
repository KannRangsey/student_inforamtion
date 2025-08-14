<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StudentModel;
class AcademicYear extends Model
{
    //
    protected $table = 'acdemicyear'; // check your actual table name

    protected $fillable = ['year', 'status'];

    public function students()
    {
        return $this->hasMany(StudentModel::class, 'academic_year_id');
    }
}
