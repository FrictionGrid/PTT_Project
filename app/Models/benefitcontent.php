<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class benefitcontent extends Model
{
   protected $table = 'benefitcontents';

    protected $fillable = [
        'contentTH',
        'contentEN',
    ];
}
