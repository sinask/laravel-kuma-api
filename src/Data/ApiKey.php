<?php

namespace UptimeKuma\LaravelApi\Data;

/**
 * Data Transfer Object for API Key entities.
 */
class ApiKey
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?string $key = null,
        public readonly ?string $createdDate = null,
        public readonly ?bool $active = null,
        public readonly ?string $expires = null,
        public readonly ?int $userId = null,
    ) {}

    /**
     * Create an ApiKey instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            key: $data['key'] ?? null,
            createdDate: $data['createdDate'] ?? null,
            active: $data['active'] ?? null,
            expires: $data['expires'] ?? null,
            userId: $data['userId'] ?? null,
        );
    }

    /**
     * Convert the ApiKey to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'key' => $this->key,
            'createdDate' => $this->createdDate,
            'active' => $this->active,
            'expires' => $this->expires,
            'userId' => $this->userId,
        ], fn ($value) => $value !== null);
    }
}
