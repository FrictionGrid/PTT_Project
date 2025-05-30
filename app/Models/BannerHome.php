<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerHome extends Model
{
      protected $table = 'banner_homes';
     protected $fillable = [
        'headlineTH',
        'headlineEN',
        'contentTH',
        'contentEN',
        'image',
    ];
}

