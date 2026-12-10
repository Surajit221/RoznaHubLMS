<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReaderPage extends Model
{
    protected $fillable = [
        'reader_id',
        'page_number',
        'title',
        'content',
        'image_prompt',
        'image'
    ];

    public function reader()
    {
        return $this->belongsTo(Reader::class);
    }
}
