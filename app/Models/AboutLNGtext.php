<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutLNGtext extends Model
{
    protected $table = 'about_l_n_gtexts';
    protected $fillable = [
        'TopicTH',
        'TopicEN',
        'TextTH',
        'TextEN',
        'icon',

    ];
}
