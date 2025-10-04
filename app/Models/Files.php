<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Images;

class Files extends Model
{
    use HasFactory;

    public function images(): HasOne
    {
        return $this->hasOne(Images::class, 'file_id');
    }
}
