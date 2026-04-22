<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['course_id', 'sender_id', 'message', 'type', 'file_path'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
