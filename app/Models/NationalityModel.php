<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
class NationalityModel extends Model
{
    //
    protected $table = 'nationality';
    protected $fillable = ['name', 'status'];

    public function students()
    {
        return $this->hasMany(Student::class, 'nationality_id');
    }
}
