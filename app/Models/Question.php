<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    public $timestamps = false;

    protected $fillable = ['quiz_id', 'question', 'type', 'marks', 'order_index'];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class)->orderBy('order_index');
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }
}
