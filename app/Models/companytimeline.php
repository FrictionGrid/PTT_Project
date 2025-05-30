<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class companytimeline extends Model
{
     protected $table = 'companytimelines';
     protected $fillable = [
        'date_TH',
        'date_EN ',
        'image',
        'text_TH',
        'text_EN',
    ];
}

