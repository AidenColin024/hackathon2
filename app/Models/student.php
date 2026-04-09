<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['name', 'student_number', 'email', 'class', 'date_of_birth'];

    protected $casts = ['date_of_birth' => 'date'];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function attendancePercentage(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) return 100.0;
        $present = $this->attendances()->where('status', 'present')->count();
        return round(($present / $total) * 100, 1);
    }

    public function averageGrade(): float
    {
        return round($this->grades()->avg('score') ?? 0, 1);
    }

    public function riskLevel(): string
    {
        $att = $this->attendancePercentage();
        $avg = $this->averageGrade();

        if ($att < 70 || $avg < 5.5) return 'high';
        if ($att < 80 || $avg < 6.0) return 'medium';
        return 'low';
    }
}