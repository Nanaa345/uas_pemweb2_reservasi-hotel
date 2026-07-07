<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogObserver
{
    public function created(Model $model): void
    {
        if ($this->shouldIgnore($model) || ! Auth::check()) {
            return;
        }

        $this->logActivity('create', $model);
    }

    public function updated(Model $model): void
    {
        if ($this->shouldIgnore($model) || ! Auth::check()) {
            return;
        }

        $this->logActivity('update', $model);
    }

    public function deleted(Model $model): void
    {
        if ($this->shouldIgnore($model) || ! Auth::check()) {
            return;
        }

        $this->logActivity('delete', $model);
    }

    protected function shouldIgnore(Model $model): bool
    {
        return $model instanceof ActivityLog;
    }

    protected function logActivity(string $action, Model $model): void
    {
        $modelName = class_basename($model);
        $identifier = $this->resolveIdentifier($model);
        $activity = ucfirst($action);

        $description = match ($action) {
            'create' => "Menambahkan {$modelName} baru: {$identifier}",
            'update' => "Mengubah {$modelName}: {$identifier}",
            'delete' => "Menghapus {$modelName}: {$identifier}",
            default => "Melakukan {$action} pada {$modelName}",
        };

        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => $activity,
            'description' => $description,
            'created_at' => now(),
        ]);
    }

    protected function resolveIdentifier(Model $model): string
    {
        foreach (['booking_code', 'room_number', 'nik', 'email', 'name', 'title'] as $attribute) {
            if (! empty($model->{$attribute})) {
                return (string) $model->{$attribute};
            }
        }

        return (string) $model->getKey();
    }
}
