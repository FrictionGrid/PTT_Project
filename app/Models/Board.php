<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Boarddetail;

class Board extends Model
{
    protected $table = 'boards';

    protected $fillable = [
        'nameTH',
        'nameEN',
        'positionTH',
        'positionEN',
        'image',
        'short_descTH',
        'short_descEN',
    ];

    public function details(): HasMany
    {
        // 'board_member_id' คือ FK ในตาราง boarddetails
        return $this->hasMany(Boarddetail::class, 'board_id');
    }
}
