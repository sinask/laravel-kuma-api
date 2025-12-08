<?php

namespace UptimeKuma\LaravelApi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use UptimeKuma\LaravelApi\Data\ApiKey;
use UptimeKuma\LaravelApi\Data\DockerHost;
use UptimeKuma\LaravelApi\Data\Heartbeat;
use UptimeKuma\LaravelApi\Data\Incident;
use UptimeKuma\LaravelApi\Data\Maintenance;
use UptimeKuma\LaravelApi\Data\Monitor;
use UptimeKuma\LaravelApi\Data\Notification;
use UptimeKuma\LaravelApi\Data\Proxy;
use UptimeKuma\LaravelApi\Data\StatusPage;
use UptimeKuma\LaravelApi\Data\Tag;
use UptimeKuma\LaravelApi\Support\DockerType;
use UptimeKuma\LaravelApi\Support\IncidentStyle;
use UptimeKuma\LaravelApi\Support\MaintenanceStrategy;
use UptimeKuma\LaravelApi\Support\MonitorStatus;
use UptimeKuma\LaravelApi\Support\MonitorType;
use UptimeKuma\LaravelApi\Support\NotificationType;
use UptimeKuma\LaravelApi\Support\ProxyProtocol;

class DataTest extends TestCase
{
    public function testMonitorFromArray(): void
    {
        $data = [
            'id' => 1,
            'name' => 'Test Monitor',
            'type' => 'http',
            'url' => 'https://example.com',
            'interval' => 60,
            'active' => true,
        ];

        $monitor = Monitor::fromArray($data);

        $this->assertSame(1, $monitor->id);
        $this->assertSame('Test Monitor', $monitor->name);
        $this->assertSame(MonitorType::HTTP, $monitor->type);
        $this->assertSame('https://example.com', $monitor->url);
        $this->assertSame(60, $monitor->interval);
        $this->assertTrue($monitor->active);
    }

    public function testMonitorToArray(): void
    {
        $monitor = new Monitor(
            id: 1,
            name: 'Test',
            type: MonitorType::HTTP,
            url: 'https://example.com'
        );

        $array = $monitor->toArray();

        $this->assertSame(1, $array['id']);
        $this->assertSame('Test', $array['name']);
        $this->assertSame('http', $array['type']);
    }

    public function testTagFromArray(): void
    {
        $tag = Tag::fromArray([
            'id' => 1,
            'name' => 'Production',
            'color' => '#ff0000',
        ]);

        $this->assertSame(1, $tag->id);
        $this->assertSame('Production', $tag->name);
        $this->assertSame('#ff0000', $tag->color);
    }

    public function testNotificationFromArray(): void
    {
        $notification = Notification::fromArray([
            'id' => 1,
            'name' => 'Discord',
            'type' => 'discord',
            'isDefault' => true,
            'discordWebhookUrl' => 'https://discord.com/webhook',
        ]);

        $this->assertSame(1, $notification->id);
        $this->assertSame('Discord', $notification->name);
        $this->assertSame(NotificationType::DISCORD, $notification->type);
        $this->assertTrue($notification->isDefault);
        $this->assertArrayHasKey('discordWebhookUrl', $notification->config);
    }

    public function testProxyFromArray(): void
    {
        $proxy = Proxy::fromArray([
            'id' => 1,
            'protocol' => 'socks5',
            'host' => 'proxy.example.com',
            'port' => 1080,
            'active' => true,
        ]);

        $this->assertSame(1, $proxy->id);
        $this->assertSame(ProxyProtocol::SOCKS5, $proxy->protocol);
        $this->assertSame('proxy.example.com', $proxy->host);
        $this->assertSame(1080, $proxy->port);
    }

    public function testStatusPageFromArray(): void
    {
        $statusPage = StatusPage::fromArray([
            'id' => 1,
            'slug' => 'main',
            'title' => 'Service Status',
            'published' => true,
        ]);

        $this->assertSame(1, $statusPage->id);
        $this->assertSame('main', $statusPage->slug);
        $this->assertSame('Service Status', $statusPage->title);
        $this->assertTrue($statusPage->published);
    }

    public function testIncidentFromArray(): void
    {
        $incident = Incident::fromArray([
            'id' => 1,
            'title' => 'Service Degradation',
            'content' => 'We are investigating.',
            'style' => 'warning',
        ]);

        $this->assertSame(1, $incident->id);
        $this->assertSame('Service Degradation', $incident->title);
        $this->assertSame(IncidentStyle::WARNING, $incident->style);
    }

    public function testMaintenanceFromArray(): void
    {
        $maintenance = Maintenance::fromArray([
            'id' => 1,
            'title' => 'Weekly Maintenance',
            'strategy' => 'recurring-weekday',
            'active' => true,
        ]);

        $this->assertSame(1, $maintenance->id);
        $this->assertSame('Weekly Maintenance', $maintenance->title);
        $this->assertSame(MaintenanceStrategy::RECURRING_WEEKDAY, $maintenance->strategy);
    }

    public function testHeartbeatFromArray(): void
    {
        $heartbeat = Heartbeat::fromArray([
            'id' => 1,
            'monitor_id' => 5,
            'status' => 1,
            'ping' => 50,
            'msg' => 'OK',
        ]);

        $this->assertSame(1, $heartbeat->id);
        $this->assertSame(5, $heartbeat->monitorId);
        $this->assertSame(MonitorStatus::UP, $heartbeat->status);
        $this->assertSame(50, $heartbeat->ping);
        $this->assertTrue($heartbeat->isUp());
        $this->assertFalse($heartbeat->isDown());
    }

    public function testHeartbeatIsDown(): void
    {
        $heartbeat = Heartbeat::fromArray([
            'status' => 2,
        ]);

        $this->assertTrue($heartbeat->isDown());
        $this->assertFalse($heartbeat->isUp());
    }

    public function testDockerHostFromArray(): void
    {
        $dockerHost = DockerHost::fromArray([
            'id' => 1,
            'name' => 'Local Docker',
            'dockerType' => 'socket',
            'dockerDaemon' => '/var/run/docker.sock',
        ]);

        $this->assertSame(1, $dockerHost->id);
        $this->assertSame('Local Docker', $dockerHost->name);
        $this->assertSame(DockerType::SOCKET, $dockerHost->dockerType);
    }

    public function testApiKeyFromArray(): void
    {
        $apiKey = ApiKey::fromArray([
            'id' => 1,
            'name' => 'CI/CD',
            'key' => 'uk_xxxxx',
            'active' => true,
        ]);

        $this->assertSame(1, $apiKey->id);
        $this->assertSame('CI/CD', $apiKey->name);
        $this->assertSame('uk_xxxxx', $apiKey->key);
        $this->assertTrue($apiKey->active);
    }

    public function testMonitorWithMethod(): void
    {
        $monitor = new Monitor(id: 1, name: 'Original');
        $updated = $monitor->with(['name' => 'Updated']);

        $this->assertSame('Original', $monitor->name);
        $this->assertSame('Updated', $updated->name);
        $this->assertSame(1, $updated->id);
    }
}
