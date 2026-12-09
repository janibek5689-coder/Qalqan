<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'user_id', 'test_id', 'resilience_index', 'level', 'scale_scores',
        'flags', 'recommendations', 'needs_attention', 'status', 'psychologist_note',
    ];

    protected $casts = [
        'scale_scores' => 'array',
        'flags' => 'array',
        'recommendations' => 'array',
        'needs_attention' => 'boolean',
    ];

    public const LEVELS = [
        'high'   => ['Жоғары', 'success'],
        'medium' => ['Орташа', 'warning'],
        'low'    => ['Төмен', 'danger'],
    ];

    public const STATUSES = [
        'new'      => 'Жаңа',
        'reviewed' => 'Қаралды',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function levelLabel(): string
    {
        return self::LEVELS[$this->level][0] ?? $this->level;
    }

    public function levelColor(): string
    {
        return self::LEVELS[$this->level][1] ?? 'secondary';
    }
}
