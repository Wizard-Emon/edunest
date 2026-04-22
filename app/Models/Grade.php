<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['submission_id', 'teacher_id', 'marks', 'feedback', 'graded_at'];

    protected $casts = ['graded_at' => 'datetime', 'marks' => 'decimal:2'];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
