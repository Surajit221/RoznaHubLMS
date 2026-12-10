<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReaderProgress extends Model
{
    protected $fillable = [
        'reader_id',
        'user_id',
        'current_page',
        'page_read',
        'word_know',
        'summaries',
        'logs',
        'completed'
    ];
}
