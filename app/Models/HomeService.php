<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeService extends Model
{
    protected $table = 'home_services';
    protected $fillable = [
        'contentTH',
        'contentEN',
        'image',
    ];
}

