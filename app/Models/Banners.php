<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Images;

class Banners extends Model
{
    use HasFactory;

    public function images()
    {
        return $this->belongsTo(Images::class, 'image_id');
    }
}
