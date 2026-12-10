<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReaderLogs extends Model
{
    use HasFactory;

    protected $table = 'reader_logs';

    protected $fillable = [
        'reader_id',
        'user_id',
        'current_page',
        'page_read',
        'word_know',
        'summaries',
        'logs',
        'completed',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'page_read'   => 'integer',
        'word_know'   => 'integer',
        'summaries'   => 'integer',
        'logs'        => 'integer',
        'completed'   => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 🔗 User (hub_users table)
    public function user()
    {
        return $this->belongsTo(HubUser::class, 'user_id');
    }

    // 🔗 Book (readers table)
    public function reader()
    {
        return $this->belongsTo(Reader::class, 'reader_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes (VERY USEFUL)
    |--------------------------------------------------------------------------
    */

    // Active readers (read at least 1 page)
    public function scopeActive($query)
    {
        return $query->where('page_read', '>', 0);
    }

    // Completed books
    public function scopeCompleted($query)
    {
        return $query->where('completed', 1);
    }

    // Filter by course
    public function scopeCourse($query, $courseId)
    {
        return $query->whereHas('reader', function ($q) use ($courseId) {
            $q->where('course_id', $courseId);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods (🔥 Dashboard Ready)
    |--------------------------------------------------------------------------
    */

    // After reading activity (boolean)
    public function getHasAfterReadingAttribute()
    {
        return ($this->summaries + $this->logs + $this->word_know) > 0;
    }

    // Reading score (optional metric)
    public function getActivityScoreAttribute()
    {
        return ($this->word_know * 1) + ($this->summaries * 2) + ($this->logs * 2);
    }
}
