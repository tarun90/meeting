<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'speaker',
        'day',
        'type',
        'time_start',
        'time_end',
        'room',
        'responses',
    ];

    protected $casts = [
        'responses' => 'integer',
    ];

    /**
     * Format time_start as HH:MM for display (e.g. "09:00").
     */
    public function getTimeStartAttribute($value): string
    {
        return substr($value, 0, 5); // trim seconds if stored as HH:MM:SS
    }

    public function getTimeEndAttribute($value): string
    {
        return substr($value, 0, 5);
    }

    public function registrations()
    {
        return $this->hasMany(SessionRegistration::class);
    }

    public function scopeByDay($query, string $day)
    {
        return $query->where('day', $day);
    }
}
