<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['tutoring_session_id', 'user_id'];

    public function tutoringSession()
    {
        return $this->belongsTo(TutoringSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
