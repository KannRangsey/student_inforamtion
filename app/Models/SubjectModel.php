<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ExamModel;
class SubjectModel extends Model
{
    //
    protected $table = 'subject';
    protected $fillable = ['name'];

    public function exams()
    {
        return $this->hasMany(ExamModel::class);
    }
}
