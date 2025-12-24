<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutLNG extends Model
{
     protected $table = 'about_l_n_g_s';
     protected $fillable = [
        'TopicTH',
        'TopicEN',
          'contentTH',
        'contentEN',
          'icon',

    ];
}
