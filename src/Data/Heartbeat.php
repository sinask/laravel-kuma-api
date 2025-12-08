<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\MonitorStatus;

/**
 * Data Transfer Object for Heartbeat entities.
 */
class Heartbeat
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?int $monitorId = null,
        public readonly ?MonitorStatus $status = null,
        public readonly ?string $msg = null,
        public readonly ?string $time = null,
        public readonly ?int $ping = null,
        public readonly ?bool $important = null,
        public readonly ?int $duration = null,
    ) {}

    /**
     * Create a Heartbeat instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            monitorId: $data['monitor_id'] ?? $data['monitorId'] ?? null,
            status: isset($data['status']) ? MonitorStatus::tryFrom($data['status']) : null,
            msg: $data['msg'] ?? null,
            time: $data['time'] ?? null,
            ping: $data['ping'] ?? null,
            important: $data['important'] ?? null,
            duration: $data['duration'] ?? null,
        );
    }

    /**
     * Convert the Heartbeat to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'monitorId' => $this->monitorId,
            'status' => $this->status?->value,
            'msg' => $this->msg,
            'time' => $this->time,
            'ping' => $this->ping,
            'important' => $this->important,
            'duration' => $this->duration,
        ], fn ($value) => $value !== null);
    }

    /**
     * Check if the heartbeat indicates the monitor is up.
     */
    public function isUp(): bool
    {
        return $this->status === MonitorStatus::UP;
    }

    /**
     * Check if the heartbeat indicates the monitor is down.
     */
    public function isDown(): bool
    {
        return $this->status === MonitorStatus::DOWN;
    }
}
