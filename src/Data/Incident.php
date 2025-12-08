<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\IncidentStyle;

/**
 * Data Transfer Object for Incident entities (used on Status Pages).
 */
class Incident
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $title = null,
        public readonly ?string $content = null,
        public readonly ?IncidentStyle $style = null,
        public readonly ?string $createdDate = null,
        public readonly ?string $lastUpdatedDate = null,
        public readonly ?bool $pin = null,
    ) {}

    /**
     * Create an Incident instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            title: $data['title'] ?? null,
            content: $data['content'] ?? null,
            style: isset($data['style']) ? IncidentStyle::tryFrom($data['style']) : null,
            createdDate: $data['createdDate'] ?? null,
            lastUpdatedDate: $data['lastUpdatedDate'] ?? null,
            pin: $data['pin'] ?? null,
        );
    }

    /**
     * Convert the Incident to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'style' => $this->style?->value,
            'createdDate' => $this->createdDate,
            'lastUpdatedDate' => $this->lastUpdatedDate,
            'pin' => $this->pin,
        ], fn ($value) => $value !== null);
    }
}
