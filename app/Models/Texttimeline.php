<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Texttimeline extends Model
{
  protected $table = 'texttimelines';
     protected $fillable = [
        'TopicTH',
        'TopicEN',
        'TextTH',
        'TextEN',
    ];}
