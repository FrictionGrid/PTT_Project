<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeWelcome extends Model
{
    protected $table = 'home_welcomes';
    protected $fillable = [
        'topic_TH',
        'topic_EN',
        'text_TH',
        'text_EN',
        'image',
    ];
}
