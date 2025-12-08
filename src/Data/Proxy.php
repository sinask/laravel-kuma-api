<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\ProxyProtocol;

/**
 * Data Transfer Object for Proxy entities.
 */
class Proxy
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?ProxyProtocol $protocol = null,
        public readonly ?string $host = null,
        public readonly ?int $port = null,
        public readonly ?bool $auth = null,
        public readonly ?string $username = null,
        public readonly ?string $password = null,
        public readonly ?bool $active = null,
        public readonly ?bool $default = null,
        public readonly ?bool $applyExisting = null,
        public readonly ?int $userId = null,
        public readonly ?string $createdDate = null,
    ) {}

    /**
     * Create a Proxy instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            protocol: isset($data['protocol']) ? ProxyProtocol::tryFrom($data['protocol']) : null,
            host: $data['host'] ?? null,
            port: $data['port'] ?? null,
            auth: $data['auth'] ?? null,
            username: $data['username'] ?? null,
            password: $data['password'] ?? null,
            active: $data['active'] ?? null,
            default: $data['default'] ?? null,
            applyExisting: $data['applyExisting'] ?? null,
            userId: $data['userId'] ?? null,
            createdDate: $data['createdDate'] ?? null,
        );
    }

    /**
     * Convert the Proxy to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'protocol' => $this->protocol?->value,
            'host' => $this->host,
            'port' => $this->port,
            'auth' => $this->auth,
            'username' => $this->username,
            'password' => $this->password,
            'active' => $this->active,
            'default' => $this->default,
            'applyExisting' => $this->applyExisting,
            'userId' => $this->userId,
            'createdDate' => $this->createdDate,
        ], fn ($value) => $value !== null);
    }
}
