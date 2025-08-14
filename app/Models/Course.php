<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    //
    protected $fillable = ['code', 'name', 'description', 'credit_hours', 'program_id'];

    public function enrollments() {
        return $this->hasMany(Enrollment::class);
    }

    public function schedules() {
        return $this->hasMany(ClassSchedule::class);
    }

    public function attendances() {
        return $this->hasMany(Attendance::class);
    }
}
