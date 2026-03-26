<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'country',
        'country_flag',
        'avatar_bg',
        'sort_order',
    ];

    /**
     * Auto-compute initials from the speaker's name.
     * e.g. "Dr. Akinwumi Adesina" → "AA"
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        // skip titles like Dr., Prof., Mr., Mrs.
        $words = array_filter($words, fn($w) => !preg_match('/^(Dr|Prof|Mr|Mrs|Ms|Hon)\.?$/i', $w));
        $words = array_values($words);

        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[count($words) - 1], 0, 1));
        }

        return strtoupper(substr($this->name, 0, 2));
    }
}
