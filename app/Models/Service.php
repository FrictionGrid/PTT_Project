<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
     protected $fillable = [
        'contentTH',
        'contentEN',
        'image1',
        'image2',
        'text_TH',
        'text_EN',
    ];
}
