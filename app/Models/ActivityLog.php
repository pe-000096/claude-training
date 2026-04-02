<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $guarded = [];

    public static function record(string $userName, string $action, string $description, ?string $targetType = null, ?int $targetId = null): self
    {
        return self::create([
            'user_name' => $userName,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'description' => $description,
        ]);
    }
}
