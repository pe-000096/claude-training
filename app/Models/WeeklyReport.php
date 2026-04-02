<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyReport extends Model
{
    // 意図的な問題: $guarded = [] は全カラム一括代入を許可してしまう
    protected $guarded = [];

    protected $casts = [
        'week_start' => 'date',
    ];

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'asc');
    }
}
