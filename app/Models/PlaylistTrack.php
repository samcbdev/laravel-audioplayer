<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaylistTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'playlist_id', 'audio_track_id', 'position', 'added_by',
    ];

    public function playlist()
    {
        return $this->belongsTo(Playlist::class, 'playlist_id');
    }

    public function audioTrack()
    {
        return $this->belongsTo(AudioTrack::class, 'audio_track_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
