<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyContenttwo extends Model
{ 
    protected $table = 'company_contenttwos';
    protected $fillable = [
        'TopicTH',
        'TopicEN',
        'Topic_TH',
        'Topic_EN',
        'contentTH',
        'contentEN',
        'headlineTH',
        'headlineEN',
        'image',
    ];
}
