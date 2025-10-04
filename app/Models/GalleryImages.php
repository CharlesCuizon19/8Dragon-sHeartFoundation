<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryImages extends Model
{
    use HasFactory;

    public function galleries()
    {
        return $this->belongsTo(Galleries::class, 'gallery_id');
    }

    public function images()
    {
        return $this->belongsTo(Images::class, 'image_id');
    }
}
