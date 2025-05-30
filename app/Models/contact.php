<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact extends Model
{
     protected $table = 'contacts';
    protected $fillable = [
        'name_TH',
        'name_EN',
        'address_TH',
        'address_EN',
        'image',
         'phone',
        'email',
        'google_maps_link	',
        'openday_TH',
        'openday_EN',
        'openhours_TH',
        'openhours_EN',
    ];
}
