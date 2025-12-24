<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    /**
     * ฟิลด์ที่สามารถกรอกได้ (mass assignable)
     */
    protected $fillable = [
        'name',
    ];

    /**
     * ความสัมพันธ์แบบ One-to-Many กับ Announcement
     */
    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }
}
