<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
     protected $fillable = [
        'headline',
        'image1',
        'image2',
        'image3',
        'image4',
    ];
}
