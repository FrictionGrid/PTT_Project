<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aboutbannertwo extends Model
{
      protected $table = 'aboutbannertwos';
     protected $fillable = [
        'headlineTH',
        'headlineEN',
          'contentTH',
        'contentEN',
          '	image',

    ];
}
