<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionnaireSubmission extends Model
{
    protected $fillable = ['questionnaire_id', 'student_id', 'total_score', 'risk_level', 'answers'];

    protected function casts(): array
    {
        return ['answers' => 'array'];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }
}
