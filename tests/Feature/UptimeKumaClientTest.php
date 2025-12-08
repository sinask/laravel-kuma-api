<?php

namespace UptimeKuma\LaravelApi\Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use UptimeKuma\LaravelApi\Exceptions\AuthenticationException;
use UptimeKuma\LaravelApi\Exceptions\UptimeKumaException;
use UptimeKuma\LaravelApi\Http\UptimeKumaClient;

class UptimeKumaClientTest extends TestCase
{
    // =========================================================================
    // Authentication Tests
    // =========================================================================

    public function testLoginStoresToken(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['token' => 'abc123'])),
        ]);

        $client = $this->makeClient($mock);
        $client->login('demo', 'secret');

        $this->assertSame('abc123', $client->token());
    }

    public function testLoginRequiresTokenFromServer(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true])),
        ]);

        $client = $this->makeClient($mock);

        $this->expectException(AuthenticationException::class);

        $client->login('demo', 'secret');
    }

    public function testClientThrowsExceptionForHttpErrors(): void
    {
        $mock = new MockHandler([
            new Response(500, [], json_encode(['msg' => 'Internal error'])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');

        $this->expectException(UptimeKumaException::class);
        $this->expectExceptionMessage('Internal error');

        $client->monitors();
    }

    public function testClientAutoLogsInWhenCredentialsProvided(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['token' => 'abc123'])),
            new Response(200, [], json_encode(['data' => [['id' => 1, 'name' => 'Example']]])),
        ]);

        $client = $this->makeClient($mock, 'demo', 'secret');

        $monitors = $client->monitors();

        $this->assertSame('abc123', $client->token());
        $this->assertSame(['data' => [['id' => 1, 'name' => 'Example']]], $monitors);
    }

    public function testLogoutClearsToken(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $client->logout();

        $this->assertNull($client->token());
    }

    public function testUsingTokenCreatesNewInstance(): void
    {
        $mock = new MockHandler([]);
        $client = $this->makeClient($mock);
        $newClient = $client->usingToken('new-token');

        $this->assertNull($client->token());
        $this->assertSame('new-token', $newClient->token());
        $this->assertNotSame($client, $newClient);
    }

    // =========================================================================
    // Monitor Tests
    // =========================================================================

    public function testGetMonitors(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'monitors' => [
                    ['id' => 1, 'name' => 'Website', 'type' => 'http'],
                    ['id' => 2, 'name' => 'API', 'type' => 'http'],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->monitors();

        $this->assertArrayHasKey('monitors', $result);
        $this->assertCount(2, $result['monitors']);
    }

    public function testGetMonitor(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'monitor' => ['id' => 1, 'name' => 'Website', 'type' => 'http'],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->monitor(1);

        $this->assertArrayHasKey('monitor', $result);
        $this->assertSame(1, $result['monitor']['id']);
    }

    public function testCreateMonitor(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'ok' => true,
                'monitorID' => 5,
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->createMonitor([
            'name' => 'New Monitor',
            'type' => 'http',
            'url' => 'https://example.com',
        ]);

        $this->assertTrue($result['ok']);
        $this->assertSame(5, $result['monitorID']);
    }

    public function testPauseMonitor(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true, 'msg' => 'Paused Successfully'])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->pauseMonitor(1);

        $this->assertTrue($result['ok']);
    }

    public function testResumeMonitor(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true, 'msg' => 'Resumed Successfully'])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->resumeMonitor(1);

        $this->assertTrue($result['ok']);
    }

    // =========================================================================
    // Tags Tests
    // =========================================================================

    public function testGetTags(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'tags' => [
                    ['id' => 1, 'name' => 'Production', 'color' => '#ff0000'],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->tags();

        $this->assertArrayHasKey('tags', $result);
    }

    public function testCreateTag(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'ok' => true,
                'tag' => ['id' => 1, 'name' => 'Production', 'color' => '#ff0000'],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->createTag('Production', '#ff0000');

        $this->assertTrue($result['ok']);
    }

    // =========================================================================
    // Notifications Tests
    // =========================================================================

    public function testGetNotifications(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'notifications' => [
                    ['id' => 1, 'name' => 'Discord', 'type' => 'discord'],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->notifications();

        $this->assertArrayHasKey('notifications', $result);
    }

    public function testTestNotification(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true, 'msg' => 'Sent Successfully'])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->testNotification([
            'type' => 'discord',
            'discordWebhookUrl' => 'https://discord.com/api/webhooks/test',
        ]);

        $this->assertTrue($result['ok']);
    }

    // =========================================================================
    // Status Pages Tests
    // =========================================================================

    public function testGetStatusPages(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'statusPages' => [
                    ['id' => 1, 'slug' => 'main', 'title' => 'Status'],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->statusPages();

        $this->assertArrayHasKey('statusPages', $result);
    }

    public function testCreateStatusPage(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->createStatusPage('test-page', 'Test Page');

        $this->assertTrue($result['ok']);
    }

    public function testPostIncident(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => true])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->postIncident('test-page', 'Incident', 'Content', 'warning');

        $this->assertTrue($result['ok']);
    }

    // =========================================================================
    // Maintenance Tests
    // =========================================================================

    public function testGetMaintenances(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'maintenanceList' => [
                    ['id' => 1, 'title' => 'Weekly Maintenance'],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->maintenances();

        $this->assertArrayHasKey('maintenanceList', $result);
    }

    // =========================================================================
    // Proxies Tests
    // =========================================================================

    public function testGetProxies(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'proxies' => [
                    ['id' => 1, 'host' => 'proxy.example.com'],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->proxies();

        $this->assertArrayHasKey('proxies', $result);
    }

    // =========================================================================
    // Metrics Tests
    // =========================================================================

    public function testGetHeartbeats(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'heartbeats' => [
                    ['id' => 1, 'status' => 1, 'ping' => 50],
                ],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->heartbeats(1, 24);

        $this->assertArrayHasKey('heartbeats', $result);
    }

    public function testAvgPing(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'avgPing' => ['1' => 50, '2' => 75],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->avgPing();

        $this->assertArrayHasKey('avgPing', $result);
    }

    public function testUptime(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'uptime' => ['1' => 99.9, '2' => 100.0],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->uptime();

        $this->assertArrayHasKey('uptime', $result);
    }

    // =========================================================================
    // Settings & Database Tests
    // =========================================================================

    public function testGetSettings(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'settings' => ['primaryBaseURL' => 'https://status.example.com'],
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->settings();

        $this->assertArrayHasKey('settings', $result);
    }

    public function testDatabaseSize(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'size' => 1024000,
            ])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');
        $result = $client->databaseSize();

        $this->assertArrayHasKey('size', $result);
    }

    // =========================================================================
    // Error Handling Tests
    // =========================================================================

    public function testThrowsAuthenticationExceptionOn401(): void
    {
        $mock = new MockHandler([
            new Response(401, [], json_encode(['msg' => 'Unauthorized'])),
        ]);

        $client = $this->makeClient($mock)->usingToken('invalid');

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('Unauthorized');

        $client->monitors();
    }

    public function testThrowsExceptionOnOkFalse(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['ok' => false, 'msg' => 'Something went wrong'])),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');

        $this->expectException(UptimeKumaException::class);
        $this->expectExceptionMessage('Something went wrong');

        $client->createMonitor(['name' => 'Test']);
    }

    public function testThrowsExceptionOnInvalidJson(): void
    {
        $mock = new MockHandler([
            new Response(200, [], 'not valid json'),
        ]);

        $client = $this->makeClient($mock)->usingToken('abc123');

        $this->expectException(UptimeKumaException::class);
        $this->expectExceptionMessage('Unable to decode JSON response');

        $client->monitors();
    }

    public function testRequiresAuthenticationWhenNoCredentials(): void
    {
        $mock = new MockHandler([]);

        $client = $this->makeClient($mock);

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('not authenticated');

        $client->monitors();
    }

    // =========================================================================
    // Helper Methods
    // =========================================================================

    private function makeClient(MockHandler $mock, ?string $username = null, ?string $password = null): UptimeKumaClient
    {
        $http = new Client([
            'handler' => HandlerStack::create($mock),
            'http_errors' => false,
        ]);

        return new UptimeKumaClient('https://example.com', $username, $password, null, $http);
    }
}
