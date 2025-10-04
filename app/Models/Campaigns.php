<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaigns extends Model
{
    use HasFactory;

    public function images()
    {
        return $this->belongsTo(Images::class, 'cover_image_id');
    }

    public function campaign_gallery()
    {
        return $this->hasOne(CampaignGalleries::class, 'campaign_id');
    }
}
