<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    //
    use HasFactory;

    protected $table = 'rsvps';

    protected $fillable = [
        'name',
        'group',
        'phone',
        'attendance',
        'message',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
