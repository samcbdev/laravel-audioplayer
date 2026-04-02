<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'created_by', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tracks()
    {
        return $this->hasMany(PlaylistTrack::class, 'playlist_id');
    }
}
