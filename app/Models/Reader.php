<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reader extends Model
{
    protected $fillable = ['title', 'level', 'topic'];

    public function pages()
    {
        return $this->hasMany(ReaderPage::class);
    }

    public function vocabularies()
    {
        return $this->hasMany(ReaderVocabulary::class);
    }
}
