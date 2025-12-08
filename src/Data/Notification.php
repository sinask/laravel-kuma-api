<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\NotificationType;

/**
 * Data Transfer Object for Notification entities.
 */
class Notification
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?NotificationType $type = null,
        public readonly ?bool $isDefault = null,
        public readonly ?bool $active = null,
        public readonly ?int $userId = null,
        public readonly ?array $config = null,
    ) {}

    /**
     * Create a Notification instance from an array.
     */
    public static function fromArray(array $data): self
    {
        // Extract the type-specific config from the data
        $config = $data;
        unset($config['id'], $config['name'], $config['type'], $config['isDefault'], $config['active'], $config['userId']);

        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            type: isset($data['type']) ? NotificationType::tryFrom($data['type']) : null,
            isDefault: $data['isDefault'] ?? null,
            active: $data['active'] ?? null,
            userId: $data['userId'] ?? null,
            config: ! empty($config) ? $config : null,
        );
    }

    /**
     * Convert the Notification to an array.
     */
    public function toArray(): array
    {
        $data = array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type?->value,
            'isDefault' => $this->isDefault,
            'active' => $this->active,
            'userId' => $this->userId,
        ], fn ($value) => $value !== null);

        // Merge the config back into the data
        if ($this->config !== null) {
            $data = array_merge($data, $this->config);
        }

        return $data;
    }

    /**
     * Create a new Notification with modified attributes.
     */
    public function with(array $attributes): self
    {
        $current = $this->toArray();

        return self::fromArray(array_merge($current, $attributes));
    }
}
