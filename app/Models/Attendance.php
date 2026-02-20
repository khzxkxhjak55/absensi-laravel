<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'teacher_id', 
        'class_id', 
        'subject_id', 
        'date', 
        'qr_token', 
        'qr_expires_at', 
        'start_time', 
        'end_time',
        'status',
        'closed_at',
        'locked_by'
    ];

    protected $casts = [
        'date' => 'date',
        'qr_expires_at' => 'datetime',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'status' => \App\Enums\AttendanceStatus::class,
        'closed_at' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function details()
    {
        return $this->hasMany(AttendanceDetail::class);
    }
}
