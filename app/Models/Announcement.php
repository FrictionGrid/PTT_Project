<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'announce_number',
        'name_th',
        'name_en',
        'date_th',
        'date_en',
        'pdf_file',
    ];

   
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
