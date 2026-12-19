<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['title', 'grade_label', 'youtube_id', 'description', 'is_featured', 'position'];

    protected $casts = ['is_featured' => 'boolean'];

    public function embedUrl(): string
    {
        return 'https://www.youtube.com/embed/'.$this->youtube_id.'?enablejsapi=1&rel=0&modestbranding=1';
    }

    public function watchUrl(): string
    {
        return 'https://www.youtube.com/watch?v='.$this->youtube_id;
    }

    /**
     * Poster image for the click-to-play frame. A locally stored thumbnail is
     * preferred (no third-party request); otherwise YouTube's own CDN is used.
     */
    public function posterUrl(): string
    {
        $local = 'img/videos/'.$this->youtube_id.'.jpg';
        if (is_file(public_path($local))) {
            return asset($local);
        }

        return 'https://i.ytimg.com/vi/'.$this->youtube_id.'/hqdefault.jpg';
    }
}
