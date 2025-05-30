<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pro extends Model
{
     protected $fillable = [
        'announce_no',
        'project_name',
        'announce_date',
        'file_path',
    ];
}
