<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerAbout extends Model
{
     protected $table = 'banner_abouts';
    protected $fillable = [
        'image',
    ];
}

