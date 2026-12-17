<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['questionnaire_id', 'text', 'order'];

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
