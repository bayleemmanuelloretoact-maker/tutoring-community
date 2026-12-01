<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutoringSession extends Model
{
    protected $fillable = [
        'user_id', 'subject_id', 'title', 'description',
        'session_date', 'start_time', 'end_time',
        'location', 'min_students', 'max_students',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function host()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function attendeeCount(): int
    {
        return $this->bookings_count ?? $this->bookings()->count();
    }

    public function spotsLeft(): int
    {
        return max(0, $this->max_students - $this->attendeeCount());
    }

    public function isFull(): bool
    {
        return $this->spotsLeft() === 0;
    }

    public function isConfirmed(): bool
    {
        return $this->attendeeCount() >= $this->min_students;
    }

    public function studentsNeeded(): int
    {
        return max(0, $this->min_students - $this->attendeeCount());
    }
}
