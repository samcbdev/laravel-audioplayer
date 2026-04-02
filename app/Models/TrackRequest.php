<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie', 'audio_link', 'created_by', 'status_by', 'status'
    ];
}
