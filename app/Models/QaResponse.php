<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QaResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'organisation',
        'question_index',
        'selected_option',
        'correct',
    ];

    protected $casts = [
        'correct'         => 'boolean',
        'question_index'  => 'integer',
        'selected_option' => 'integer',
    ];
}
