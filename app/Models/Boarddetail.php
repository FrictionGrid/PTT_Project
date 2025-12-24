<?php

// app/Models/Boarddetail.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boarddetail extends Model
{
    protected $table = 'boarddetails';
    protected $fillable = [
        'board_id',
        'titleTH', 'contentTH',
        'titleEN', 'contentEN',
    ];

    /**
     * ฟังก์ชันนี้ต้องบอก Laravel ว่า FK ใน boarddetails คือ board_member_id
     * และ owner key (PK) บน boards คือ id
     */
    public function board(): BelongsTo
    {
        return $this->belongsTo(
            Board::class,       // Model แม่
            'board_id',  // FK ในตาราง boarddetails
            'id'                // PK ในตาราง boards
        );
    }
}
