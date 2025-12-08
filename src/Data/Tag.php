<?php

namespace UptimeKuma\LaravelApi\Data;

/**
 * Data Transfer Object for Tag entities.
 */
class Tag
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?string $color = null,
    ) {}

    /**
     * Create a Tag instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            color: $data['color'] ?? null,
        );
    }

    /**
     * Convert the Tag to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'color' => $this->color,
        ], fn ($value) => $value !== null);
    }
}
