<?php

declare(strict_types=1);

namespace App\Services;

use Panelume\Models\Activity;
use Panelume\Resources\Resource;
use Panelume\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

class RedactedActivityLogger extends ActivityLogger
{
    public function logCreated(Resource $resource, Model $record, array $data, ?string $panelId = null): ?Activity
    {
        return parent::logCreated($resource, $record, $this->withoutHidden($record, $data), $panelId);
    }

    public function logUpdated(Resource $resource, Model $record, array $original, array $changes, ?string $panelId = null): ?Activity
    {
        return parent::logUpdated($resource, $record, $this->withoutHidden($record, $original), $this->withoutHidden($record, $changes), $panelId);
    }

    private function withoutHidden(Model $record, array $attributes): array
    {
        return array_diff_key($attributes, array_fill_keys($record->getHidden(), true));
    }
}
