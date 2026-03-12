<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'nip', 'external_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'teacher_subject_class', 'teacher_id', 'class_id')
                    ->withPivot('subject_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject_class', 'teacher_id', 'subject_id')
                    ->withPivot('class_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function homeroomClass()
    {
        return $this->hasOne(SchoolClass::class, 'wali_kelas_id');
    }
}
