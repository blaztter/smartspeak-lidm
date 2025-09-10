<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'script_text',
        'video_path',
        'audio_path',
        'score',
        'feedback',
    ];

    protected $casts = [
        'feedback' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
