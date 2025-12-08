<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\DockerType;

/**
 * Data Transfer Object for Docker Host entities.
 */
class DockerHost
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?DockerType $dockerType = null,
        public readonly ?string $dockerDaemon = null,
        public readonly ?int $userId = null,
    ) {}

    /**
     * Create a DockerHost instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            dockerType: isset($data['dockerType']) ? DockerType::tryFrom($data['dockerType']) : null,
            dockerDaemon: $data['dockerDaemon'] ?? null,
            userId: $data['userId'] ?? null,
        );
    }

    /**
     * Convert the DockerHost to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'dockerType' => $this->dockerType?->value,
            'dockerDaemon' => $this->dockerDaemon,
            'userId' => $this->userId,
        ], fn ($value) => $value !== null);
    }
}
