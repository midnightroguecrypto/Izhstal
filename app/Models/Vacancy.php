<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'salary',
        'experience',
        'schedule',
        'duties',
        'requirements',
        'conditions',
        'contact_name',
        'contact_phone',
        'contact_email',
    ];

     
    protected $casts = [
        'duties' => 'array',
        'requirements' => 'array',
        'conditions' => 'array',
    ];
}