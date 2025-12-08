<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\MaintenanceStrategy;

/**
 * Data Transfer Object for Maintenance window entities.
 */
class Maintenance
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?MaintenanceStrategy $strategy = null,
        public readonly ?bool $active = null,
        public readonly ?int $intervalDay = null,
        public readonly ?string $dateRange = null,
        public readonly ?string $timeRange = null,
        public readonly ?array $weekdays = null,
        public readonly ?array $daysOfMonth = null,
        public readonly ?string $cron = null,
        public readonly ?int $durationMinutes = null,
        public readonly ?string $timezoneOption = null,
        public readonly ?array $statusPageKeys = null,
        public readonly ?array $monitorIds = null,
    ) {}

    /**
     * Create a Maintenance instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            title: $data['title'] ?? null,
            description: $data['description'] ?? null,
            strategy: isset($data['strategy']) ? MaintenanceStrategy::tryFrom($data['strategy']) : null,
            active: $data['active'] ?? null,
            intervalDay: $data['intervalDay'] ?? null,
            dateRange: is_array($data['dateRange'] ?? null) ? json_encode($data['dateRange']) : ($data['dateRange'] ?? null),
            timeRange: is_array($data['timeRange'] ?? null) ? json_encode($data['timeRange']) : ($data['timeRange'] ?? null),
            weekdays: $data['weekdays'] ?? null,
            daysOfMonth: $data['daysOfMonth'] ?? null,
            cron: $data['cron'] ?? null,
            durationMinutes: $data['durationMinutes'] ?? null,
            timezoneOption: $data['timezoneOption'] ?? null,
            statusPageKeys: $data['statusPageKeys'] ?? null,
            monitorIds: $data['monitorIds'] ?? null,
        );
    }

    /**
     * Convert the Maintenance to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'strategy' => $this->strategy?->value,
            'active' => $this->active,
            'intervalDay' => $this->intervalDay,
            'dateRange' => $this->dateRange,
            'timeRange' => $this->timeRange,
            'weekdays' => $this->weekdays,
            'daysOfMonth' => $this->daysOfMonth,
            'cron' => $this->cron,
            'durationMinutes' => $this->durationMinutes,
            'timezoneOption' => $this->timezoneOption,
            'statusPageKeys' => $this->statusPageKeys,
            'monitorIds' => $this->monitorIds,
        ], fn ($value) => $value !== null);
    }
}
