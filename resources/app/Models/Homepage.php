<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Homepage extends Model
{
    use HasFactory;

    protected $casts = [
        'latest_news_listing' => 'json',
        'testimonials_listing' => 'json',
    ];

    public function getlatestnewslistingAttribute($latest_news_listing)
    {
        return json_decode($latest_news_listing, true);
    }

    public function setlatestnewslistingAttribute($latest_news_listing)
    {
        if (is_array($latest_news_listing)) {
            $this->attributes['latest_news_listing'] = json_encode($latest_news_listing);
        }
    }

    public function gettestimonialslistingAttribute($testimonials_listing)
    {
        return json_decode($testimonials_listing, true);
    }

    public function settestimonialslistingAttribute($testimonials_listing)
    {
        if (is_array($testimonials_listing)) {
            $this->attributes['testimonials_listing'] = json_encode($testimonials_listing);
        }
    }
}
