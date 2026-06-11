<?php

namespace App\Services;

use App\Models\ActivityTimeline;
use App\Models\User;

class ActivityTimelineService
{
    public function record(User $user, string $type, string $title, ?string $description = null, ?array $metadata = null): ActivityTimeline
    {
        return ActivityTimeline::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
}
