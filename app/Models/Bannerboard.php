<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bannerboard extends Model
{
     protected $table = 'bannerboards';
    protected $fillable = [ 
        'image',
    ];
}
