<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeProcure extends Model
{
     protected $table = 'home_procures';
    protected $fillable = [
        'topic_TH',
        'topic_EN',
        'text_TH',
        'text_EN',
        'image',
    ];
}
