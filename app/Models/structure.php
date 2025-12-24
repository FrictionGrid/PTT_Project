<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class structure extends Model
{
     protected $table = 'structures';
    protected $fillable = [
        'image',
    ];
}
