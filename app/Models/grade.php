<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = ['student_id', 'course_id', 'score', 'type', 'date', 'note'];

    protected $casts = ['date' => 'date'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function letter(): string
    {
        return match(true) {
            $this->score >= 9.0 => 'A+',
            $this->score >= 8.0 => 'A',
            $this->score >= 7.0 => 'B',
            $this->score >= 6.0 => 'C',
            $this->score >= 5.5 => 'D',
            default => 'F',
        };
    }
}