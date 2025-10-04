<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignGalleries extends Model
{
    use HasFactory;

    public function contentImage()
    {
        return $this->belongsTo(Images::class, 'content_image_id');
    }

    public function campaigns()
    {
        return $this->belongsTo(Campaigns::class, 'campaign_id');
    }
}
