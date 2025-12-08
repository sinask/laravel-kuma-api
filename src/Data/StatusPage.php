<?php

namespace UptimeKuma\LaravelApi\Data;

/**
 * Data Transfer Object for Status Page entities.
 */
class StatusPage
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $slug = null,
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?string $icon = null,
        public readonly ?string $theme = null,
        public readonly ?bool $published = null,
        public readonly ?bool $showTags = null,
        public readonly ?string $domainNameList = null,
        public readonly ?string $customCss = null,
        public readonly ?string $footerText = null,
        public readonly ?bool $showPoweredBy = null,
        public readonly ?string $googleAnalyticsId = null,
        public readonly ?array $publicGroupList = null,
        public readonly ?Incident $incident = null,
    ) {}

    /**
     * Create a StatusPage instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            slug: $data['slug'] ?? null,
            title: $data['title'] ?? null,
            description: $data['description'] ?? null,
            icon: $data['icon'] ?? null,
            theme: $data['theme'] ?? null,
            published: $data['published'] ?? null,
            showTags: $data['showTags'] ?? null,
            domainNameList: is_array($data['domainNameList'] ?? null)
                ? implode(',', $data['domainNameList'])
                : ($data['domainNameList'] ?? null),
            customCss: $data['customCss'] ?? null,
            footerText: $data['footerText'] ?? null,
            showPoweredBy: $data['showPoweredBy'] ?? null,
            googleAnalyticsId: $data['googleAnalyticsId'] ?? null,
            publicGroupList: $data['publicGroupList'] ?? null,
            incident: isset($data['incident']) && is_array($data['incident'])
                ? Incident::fromArray($data['incident'])
                : null,
        );
    }

    /**
     * Convert the StatusPage to an array.
     */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon,
            'theme' => $this->theme,
            'published' => $this->published,
            'showTags' => $this->showTags,
            'domainNameList' => $this->domainNameList,
            'customCss' => $this->customCss,
            'footerText' => $this->footerText,
            'showPoweredBy' => $this->showPoweredBy,
            'googleAnalyticsId' => $this->googleAnalyticsId,
            'publicGroupList' => $this->publicGroupList,
            'incident' => $this->incident?->toArray(),
        ], fn ($value) => $value !== null);
    }
}
