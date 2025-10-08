<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    //
    use HasFactory;

    protected $table = 'banks';

    protected $fillable = [
        'name',
        'slug',
        'image',
    ];

    public function gifts()
    {
        return $this->hasMany(Gift::class);
    }
}
