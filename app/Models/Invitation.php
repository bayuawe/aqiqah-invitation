<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    //use HasFactory;

    protected $table = 'invitations';

    protected $fillable = [
        'title',
        'name',
        'event_date',
        'event_time',
        'location',
        'message',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'datetime:H:i',
    ];
}
