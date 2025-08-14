<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Program;
use App\Models\AcademicYear;
use App\Models\NationalityModel;
use App\Models\StudenttypeModle as StudentType;
use App\Models\Attendance;
use App\Models\TimeModel;
use App\Models\ScoreModel;
class StudentModel extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'NameKH',
        'NameEN',
        'gender',
        'date_of_birth',
        'email',
        'phone',
        'address',
        'enrollment_date',
        'academic_year_id',
        'program_id',
        'nationality_id',
        'student_type_id', 
        'time_id',
        'image',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrollment_date' => 'date',
    ];

    // ✅ Relationships

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function nationality()
    {
        return $this->belongsTo(NationalityModel::class, 'nationality_id');
    }

    public function studentType() // ✅ Corrected method name
    {
        return $this->belongsTo(StudentType::class, 'student_type_id');
    }
    public function attendances() {
     return $this->hasMany(Attendance::class, 'student_id');
    }
   public function time(){
    return $this->belongsTo(TimeModel::class, 'time_id');
 }
  public function scores(){
    return $this->hasMany(ScoreModel::class, 'student_id');
 }

}
