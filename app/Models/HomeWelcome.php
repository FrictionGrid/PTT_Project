<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeWelcome extends Model
{
    protected $table = 'home_welcomes';
    protected $fillable = [
        'headline',
        'image1',
        'image2',
        'image3',
        'image4',
    ];
}
