<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogImages extends Model
{
    use HasFactory;

    public function blogs()
    {
        return $this->belongsTo(Blogs::class, 'blog_id');
    }

    public function images()
    {
        return $this->belongsTo(Images::class, 'image_id');
    }
}
