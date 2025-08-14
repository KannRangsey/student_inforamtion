<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSchedule extends Model
{
    //
    protected $fillable = ['course_id', 'teacher_id', 'semester_id', 'day_of_week', 'start_time', 'end_time', 'room_number'];

    public function course() {
        return $this->belongsTo(Course::class);
    }

    public function teacher() {
        return $this->belongsTo(Teacher::class);
    }

    public function semester() {
        return $this->belongsTo(Semester::class);
    }
}
