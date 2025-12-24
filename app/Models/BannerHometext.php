<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerHometext extends Model
{
      protected $table = 'banner_hometexts';
     protected $fillable = [
        'headlineTH',
        'headlineEN',
        'contentTH',
        'contentEN',
    ];
}
