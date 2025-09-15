<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'creator_id',
        'youtube_video_id',
        'title',
        'description',
        'status',
        'views',
        'likes',
        'comments',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function engagements()
    {
        return $this->hasMany(Engagement::class);
    }
}
