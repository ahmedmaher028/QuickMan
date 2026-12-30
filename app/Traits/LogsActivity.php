<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(function ($model): void {
            $model->recordActivity('created', __('flash.activity.created', ['subject' => $model->activitySubjectName()]));
        });

        static::updated(function ($model): void {
            $dirty = array_diff_key($model->getChanges(), array_flip(['updated_at', 'remember_token', 'password']));

            if (! empty($dirty)) {
                $model->recordActivity('updated', __('flash.activity.updated', ['subject' => $model->activitySubjectName()]), [
                    'changed' => array_keys($dirty),
                ]);
            }
        });

        static::deleted(function ($model): void {
            $model->recordActivity('deleted', __('flash.activity.deleted', ['subject' => $model->activitySubjectName()]));
        });
    }

    public function activitySubjectName(): string
    {
        $label = $this->getAttribute('name')
            ?? $this->getAttribute('order_number')
            ?? $this->getAttribute('title')
            ?? $this->getAttribute('code')
            ?? '#'.$this->getKey();

        if (method_exists($this, 'displayName')) {
            $label = $this->displayName();
        }

        $subject = class_basename($this);
        $subjectKey = 'audit.subjects.'.$subject;

        if (Lang::has($subjectKey, 'en')) {
            $subject = __($subjectKey);
        }

        return "{$subject} {$label}";
    }

    public function recordActivity(string $event, string $description, array $properties = []): void
    {
        try {
            if (! class_exists(ActivityLog::class)) {
                return;
            }

            ActivityLog::query()->create([
                'user_id' => Auth::id(),
                'event' => $event,
                'subject_type' => $this->getMorphClass(),
                'subject_id' => $this->getKey(),
                'description' => $description,
                'properties' => $properties,
                'ip_address' => request()?->ip(),
                'user_agent' => request()?->userAgent(),
            ]);
        } catch (\Throwable) {
            // Never disrupt core domain mutations when audit table is unavailable.
        }
    }
}
