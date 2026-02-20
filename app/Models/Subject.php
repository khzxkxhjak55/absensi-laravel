<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_subject_class', 'subject_id', 'teacher_id')
                    ->withPivot('class_id');
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'teacher_subject_class', 'subject_id', 'class_id')
                    ->withPivot('teacher_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
