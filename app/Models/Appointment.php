<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['student_id', 'counselor_id', 'scheduled_at', 'type', 'reason', 'status', 'staff_note'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function session()
    {
        return $this->hasOne(CounselingSession::class);
    }
}
