<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StudentModel as Student;
use App\Models\ScoreModel as Score;
class Program extends Model
{
    protected $table = 'programs';

    protected $fillable = ['name', 'description', 'duration'];

    public function students()
    {
        return $this->hasMany(Student::class, 'program_id');
    }

    public function scores()
    {
        return $this->hasMany(Score::class, 'program_id');
    }
}
