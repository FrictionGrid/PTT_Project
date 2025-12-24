<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutlngInform extends Model
{
  protected $table = 'aboutlng_informs';
       protected $fillable = [
        'TopicTH',
        'TopicEN',
        'TextTH',
        'TextEN',
        'TexttwoTH',
        'TexttwoEN',
        'contentTH',
        'contentEN',
        'TopictwoTH',
        'TopictwoEN',
        'contenttwoTH',
        'contenttwoEN',
    ];
}
