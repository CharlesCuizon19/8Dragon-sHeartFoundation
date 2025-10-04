<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    use HasFactory;

    public function blog_images()
    {
        return $this->hasMany(BlogImages::class, 'blog_id', 'id');
    }

    public function images()
    {
        return $this->belongsTo(Images::class, 'cover_image_id', 'id');
    }
}
