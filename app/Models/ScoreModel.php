<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\StudentModel as Student;
use App\Models\AcademicYear;
use App\Models\Program;
class ScoreModel extends Model
{
    //
    protected $table = 'scores';
    use HasFactory;

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'program_id',
        'word',
        'excel',
        'power_point',
        'internet'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }
}
