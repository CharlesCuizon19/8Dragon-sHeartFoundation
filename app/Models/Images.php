<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Banners;
use App\Models\Blogs;
use App\Models\Files;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Images extends Model
{
    use HasFactory;

    public function files()
    {
        return $this->belongsTo(Files::class, 'file_id');
    }

    public function banners(): HasOne
    {
        return $this->hasOne(Banners::class, 'image_id');
    }

    public function images(): HasOne
    {
        return $this->hasOne(Images::class, 'image_id');
    }

    public function blogs(): HasOne
    {
        return $this->hasOne(Blogs::class, 'cover_image_id');
    }

    public function profiles()
    {
        return $this->belongsTo(Images::class, 'image_id');
    }

    public function galleries()
    {
        return $this->belongsTo(Images::class, 'image_id');
    }

    public function galleryImages()
    {
        return $this->belongsTo(Images::class, 'image_id');
    }

    public function campaigns()
    {
        return $this->hasOne(Images::class, 'cover_image_id');
    }

    public function campaignGalleries(): HasMany
    {
        return $this->hasMany(CampaignGalleries::class, 'content_image_id');
    }

    public function donations()
    {
        return $this->hasOne(Donations::class, 'receipt_image_id');
    }
}
