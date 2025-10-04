<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galleries extends Model
{
    use HasFactory;

    public function images()
    {
        return $this->belongsTo(Images::class, 'image_id', 'id');
    }

    public function galleryImages()
    {
        return $this->hasMany(GalleryImages::class, 'gallery_id', 'id');
    }
}
