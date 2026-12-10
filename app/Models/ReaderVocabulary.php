<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReaderVocabulary extends Model
{
    protected $fillable = [
        'reader_id',
        'word',
        'definition',
        'image',
    ];

    public function reader()
    {
        return $this->belongsTo(Reader::class);
    }
}
