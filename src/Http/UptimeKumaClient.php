<?php

namespace UptimeKuma\LaravelApi\Http;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use UptimeKuma\LaravelApi\Exceptions\AuthenticationException;
use UptimeKuma\LaravelApi\Exceptions\UptimeKumaException;

/**
 * Uptime Kuma API Client.
 *
 * A comprehensive Laravel-friendly client for interacting with Uptime Kuma's API.
 * This client provides methods for managing monitors, notifications, status pages,
 * maintenance windows, proxies, tags, and more.
 */
class UptimeKumaClient
{
    protected ClientInterface $http;

    protected string $baseUrl;

    protected ?string $username;

    protected ?string $password;

    protected ?string $twoFactorToken;

    protected ?string $token = null;

    protected int $timeout;

    public function __construct(
        string $baseUrl,
        ?string $username = null,
        ?string $password = null,
        ?string $twoFactorToken = null,
        ?ClientInterface $http = null,
        int $timeout = 30
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->username = $username;
        $this->password = $password;
        $this->twoFactorToken = $twoFactorToken;
        $this->timeout = $timeout;
        $this->http = $http ?: new Client([
            'base_uri' => $this->baseUrl,
            'http_errors' => false,
            'timeout' => $this->timeout,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * Create a new client instance with a specific token.
     */
    public function usingToken(?string $token): static
    {
        $clone = clone $this;
        $clone->token = $token;

        return $clone;
    }

    /**
     * Get the current authentication token.
     */
    public function token(): ?string
    {
        return $this->token;
    }

    /**
     * Get the base URL.
     */
    public function baseUrl(): string
    {
        return $this->baseUrl;
    }

    // =========================================================================
    // Authentication
    // =========================================================================

    /**
     * Authenticate against the server.
     *
     * @throws AuthenticationException
     */
    public function login(?string $username = null, ?string $password = null, ?string $twoFactorToken = null): array
    {
        $payload = [
            'username' => $username ?? $this->username,
            'password' => $password ?? $this->password,
            'token' => $twoFactorToken ?? $this->twoFactorToken ?? '',
        ];

        if (empty($payload['username']) && empty($payload['password'])) {
            // fallback to auto-login when authentication is disabled
            $payload = [];
        }

        $response = $this->request('POST', '/api/login', ['json' => $payload]);

        $token = $response['token'] ?? $response['data']['token'] ?? null;
        if (! $token) {
            throw new AuthenticationException('Uptime Kuma server did not return an authentication token.');
        }

        $this->token = $token;

        return $response;
    }

    /**
     * Login using an API key.
     */
    public function loginByToken(string $token): array
    {
        $this->token = $token;

        // Verify the token works by making a simple request
        return $this->info();
    }

    /**
     * Logout and invalidate the current session.
     */
    public function logout(): void
    {
        $this->ensureAuthenticated();

        $this->request('POST', '/api/logout');
        $this->token = null;
    }

    /**
     * Get server info.
     */
    public function info(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/info');
    }

    // =========================================================================
    // Monitors
    // =========================================================================

    /**
     * Get all monitors.
     */
    public function monitors(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/monitors');
    }

    /**
     * Get a specific monitor by ID.
     */
    public function monitor(int $monitorId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/monitors/{$monitorId}");
    }

    /**
     * Create a new monitor.
     *
     * @param  array  $attributes  Monitor attributes (name, type, url, interval, etc.)
     */
    public function createMonitor(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/monitors', ['json' => $attributes]);
    }

    /**
     * Update an existing monitor.
     */
    public function updateMonitor(int $monitorId, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/monitors/{$monitorId}", ['json' => $attributes]);
    }

    /**
     * Delete a monitor.
     */
    public function deleteMonitor(int $monitorId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/monitors/{$monitorId}");
    }

    /**
     * Pause a monitor.
     */
    public function pauseMonitor(int $monitorId): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', "/api/monitors/{$monitorId}/pause");
    }

    /**
     * Resume a paused monitor.
     */
    public function resumeMonitor(int $monitorId): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', "/api/monitors/{$monitorId}/resume");
    }

    /**
     * Get heartbeats for a monitor.
     */
    public function heartbeats(int $monitorId, int $hours = 24): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/monitors/{$monitorId}/beats", [
            'query' => ['hours' => $hours],
        ]);
    }

    /**
     * Get important heartbeats for a monitor.
     */
    public function importantHeartbeats(int $monitorId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/monitors/{$monitorId}/beats/important");
    }

    /**
     * Send a heartbeat for a push monitor.
     */
    public function sendHeartbeat(string $pushToken, ?string $status = null, ?string $msg = null, ?int $ping = null): array
    {
        $query = [];
        if ($status !== null) {
            $query['status'] = $status;
        }
        if ($msg !== null) {
            $query['msg'] = $msg;
        }
        if ($ping !== null) {
            $query['ping'] = $ping;
        }

        return $this->request('GET', "/api/push/{$pushToken}", [
            'query' => $query,
        ]);
    }

    /**
     * Get average ping for monitors.
     */
    public function avgPing(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/avg-ping');
    }

    /**
     * Get uptime for monitors.
     */
    public function uptime(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/uptime');
    }

    /**
     * Get certificate info for monitors.
     */
    public function certInfo(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/cert-info');
    }

    // =========================================================================
    // Tags
    // =========================================================================

    /**
     * Get all tags.
     */
    public function tags(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/tags');
    }

    /**
     * Get a specific tag.
     */
    public function tag(int $tagId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/tags/{$tagId}");
    }

    /**
     * Create a new tag.
     */
    public function createTag(string $name, string $color = '#000000'): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/tags', [
            'json' => [
                'name' => $name,
                'color' => $color,
            ],
        ]);
    }

    /**
     * Update an existing tag.
     */
    public function updateTag(int $tagId, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/tags/{$tagId}", ['json' => $attributes]);
    }

    /**
     * Delete a tag.
     */
    public function deleteTag(int $tagId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/tags/{$tagId}");
    }

    /**
     * Add a tag to a monitor.
     */
    public function addMonitorTag(int $tagId, int $monitorId, string $value = ''): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', "/api/monitors/{$monitorId}/tags", [
            'json' => [
                'tag_id' => $tagId,
                'value' => $value,
            ],
        ]);
    }

    /**
     * Remove a tag from a monitor.
     */
    public function deleteMonitorTag(int $tagId, int $monitorId, string $value = ''): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/monitors/{$monitorId}/tags/{$tagId}", [
            'json' => ['value' => $value],
        ]);
    }

    // =========================================================================
    // Notifications
    // =========================================================================

    /**
     * Get all notifications.
     */
    public function notifications(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/notifications');
    }

    /**
     * Get a specific notification.
     */
    public function notification(int $notificationId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/notifications/{$notificationId}");
    }

    /**
     * Create a new notification.
     *
     * @param  array  $attributes  Notification config (name, type, and provider-specific options)
     */
    public function createNotification(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/notifications', ['json' => $attributes]);
    }

    /**
     * Update an existing notification.
     */
    public function updateNotification(int $notificationId, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/notifications/{$notificationId}", ['json' => $attributes]);
    }

    /**
     * Delete a notification.
     */
    public function deleteNotification(int $notificationId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/notifications/{$notificationId}");
    }

    /**
     * Test a notification configuration.
     */
    public function testNotification(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/notifications/test', ['json' => $attributes]);
    }

    /**
     * Check if Apprise is available.
     */
    public function checkApprise(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/check-apprise');
    }

    // =========================================================================
    // Proxies
    // =========================================================================

    /**
     * Get all proxies.
     */
    public function proxies(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/proxies');
    }

    /**
     * Get a specific proxy.
     */
    public function proxy(int $proxyId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/proxies/{$proxyId}");
    }

    /**
     * Create a new proxy.
     */
    public function createProxy(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/proxies', ['json' => $attributes]);
    }

    /**
     * Update an existing proxy.
     */
    public function updateProxy(int $proxyId, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/proxies/{$proxyId}", ['json' => $attributes]);
    }

    /**
     * Delete a proxy.
     */
    public function deleteProxy(int $proxyId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/proxies/{$proxyId}");
    }

    // =========================================================================
    // Status Pages
    // =========================================================================

    /**
     * Get all status pages.
     */
    public function statusPages(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/status-pages');
    }

    /**
     * Get a specific status page.
     */
    public function statusPage(string $slug): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/status-pages/{$slug}");
    }

    /**
     * Create a new status page.
     */
    public function createStatusPage(string $slug, string $title): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/status-pages', [
            'json' => [
                'slug' => $slug,
                'title' => $title,
            ],
        ]);
    }

    /**
     * Update/save a status page.
     */
    public function updateStatusPage(string $slug, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/status-pages/{$slug}", ['json' => $attributes]);
    }

    /**
     * Delete a status page.
     */
    public function deleteStatusPage(string $slug): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/status-pages/{$slug}");
    }

    /**
     * Post an incident to a status page.
     */
    public function postIncident(string $slug, string $title, string $content, string $style = 'info'): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', "/api/status-pages/{$slug}/incident", [
            'json' => [
                'title' => $title,
                'content' => $content,
                'style' => $style,
            ],
        ]);
    }

    /**
     * Unpin an incident from a status page.
     */
    public function unpinIncident(string $slug): array
    {
        $this->ensureAuthenticated();

        return $this->request('DELETE', "/api/status-pages/{$slug}/incident");
    }

    // =========================================================================
    // Maintenance
    // =========================================================================

    /**
     * Get all maintenance windows.
     */
    public function maintenances(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/maintenances');
    }

    /**
     * Get a specific maintenance window.
     */
    public function maintenance(int $maintenanceId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/maintenances/{$maintenanceId}");
    }

    /**
     * Create a new maintenance window.
     */
    public function createMaintenance(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/maintenances', ['json' => $attributes]);
    }

    /**
     * Update an existing maintenance window.
     */
    public function updateMaintenance(int $maintenanceId, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/maintenances/{$maintenanceId}", ['json' => $attributes]);
    }

    /**
     * Delete a maintenance window.
     */
    public function deleteMaintenance(int $maintenanceId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/maintenances/{$maintenanceId}");
    }

    /**
     * Pause a maintenance window.
     */
    public function pauseMaintenance(int $maintenanceId): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', "/api/maintenances/{$maintenanceId}/pause");
    }

    /**
     * Resume a paused maintenance window.
     */
    public function resumeMaintenance(int $maintenanceId): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', "/api/maintenances/{$maintenanceId}/resume");
    }

    /**
     * Get monitors associated with a maintenance window.
     */
    public function maintenanceMonitors(int $maintenanceId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/maintenances/{$maintenanceId}/monitors");
    }

    /**
     * Get status pages associated with a maintenance window.
     */
    public function maintenanceStatusPages(int $maintenanceId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/maintenances/{$maintenanceId}/status-pages");
    }

    // =========================================================================
    // Docker Hosts
    // =========================================================================

    /**
     * Get all Docker hosts.
     */
    public function dockerHosts(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/docker-hosts');
    }

    /**
     * Get a specific Docker host.
     */
    public function dockerHost(int $dockerHostId): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', "/api/docker-hosts/{$dockerHostId}");
    }

    /**
     * Create a new Docker host.
     */
    public function createDockerHost(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/docker-hosts', ['json' => $attributes]);
    }

    /**
     * Update an existing Docker host.
     */
    public function updateDockerHost(int $dockerHostId, array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', "/api/docker-hosts/{$dockerHostId}", ['json' => $attributes]);
    }

    /**
     * Delete a Docker host.
     */
    public function deleteDockerHost(int $dockerHostId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/docker-hosts/{$dockerHostId}");
    }

    /**
     * Test a Docker host connection.
     */
    public function testDockerHost(array $attributes): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/docker-hosts/test', ['json' => $attributes]);
    }

    // =========================================================================
    // API Keys
    // =========================================================================

    /**
     * Get all API keys.
     */
    public function apiKeys(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/api-keys');
    }

    /**
     * Create a new API key.
     */
    public function createApiKey(string $name, ?string $expires = null, bool $active = true): array
    {
        $this->ensureAuthenticated();

        $payload = [
            'name' => $name,
            'active' => $active,
        ];

        if ($expires !== null) {
            $payload['expires'] = $expires;
        }

        return $this->request('POST', '/api/api-keys', ['json' => $payload]);
    }

    /**
     * Delete an API key.
     */
    public function deleteApiKey(int $apiKeyId): void
    {
        $this->ensureAuthenticated();

        $this->request('DELETE', "/api/api-keys/{$apiKeyId}");
    }

    // =========================================================================
    // Settings
    // =========================================================================

    /**
     * Get application settings.
     */
    public function settings(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/settings');
    }

    /**
     * Update application settings.
     */
    public function updateSettings(array $settings): array
    {
        $this->ensureAuthenticated();

        return $this->request('PUT', '/api/settings', ['json' => $settings]);
    }

    /**
     * Change user password.
     */
    public function changePassword(string $currentPassword, string $newPassword): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/change-password', [
            'json' => [
                'currentPassword' => $currentPassword,
                'newPassword' => $newPassword,
            ],
        ]);
    }

    // =========================================================================
    // Database
    // =========================================================================

    /**
     * Get database size information.
     */
    public function databaseSize(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/database-size');
    }

    /**
     * Shrink/optimize the database.
     */
    public function shrinkDatabase(): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/shrink-database');
    }

    /**
     * Export database backup.
     */
    public function exportBackup(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/backup');
    }

    /**
     * Import database backup.
     */
    public function importBackup(array $data): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/backup/import', ['json' => $data]);
    }

    /**
     * Clear all events/heartbeats.
     */
    public function clearEvents(): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/clear-events');
    }

    /**
     * Clear all statistics.
     */
    public function clearStatistics(): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/clear-statistics');
    }

    // =========================================================================
    // Two-Factor Authentication
    // =========================================================================

    /**
     * Prepare 2FA setup.
     */
    public function prepare2FA(string $password): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/2fa/prepare', [
            'json' => ['password' => $password],
        ]);
    }

    /**
     * Verify 2FA token.
     */
    public function verify2FA(string $token): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/2fa/verify', [
            'json' => ['token' => $token],
        ]);
    }

    /**
     * Save/enable 2FA.
     */
    public function save2FA(string $password): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/2fa/save', [
            'json' => ['password' => $password],
        ]);
    }

    /**
     * Disable 2FA.
     */
    public function disable2FA(string $password): array
    {
        $this->ensureAuthenticated();

        return $this->request('POST', '/api/2fa/disable', [
            'json' => ['password' => $password],
        ]);
    }

    /**
     * Get 2FA status.
     */
    public function status2FA(): array
    {
        $this->ensureAuthenticated();

        return $this->request('GET', '/api/2fa/status');
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    /**
     * Ensure the client is authenticated.
     *
     * @throws AuthenticationException
     */
    protected function ensureAuthenticated(): void
    {
        if (! $this->token) {
            if ($this->username || $this->password) {
                $this->login();
            } else {
                throw new AuthenticationException('The Uptime Kuma client is not authenticated.');
            }
        }
    }

    /**
     * Make an HTTP request to the API.
     *
     * @throws UptimeKumaException
     */
    protected function request(string $method, string $uri, array $options = []): array
    {
        $headers = $options['headers'] ?? [];
        if ($this->token) {
            $headers['Authorization'] = 'Bearer '.$this->token;
        }

        $options['headers'] = $headers;

        try {
            $response = $this->http->request($method, ltrim($uri, '/'), $options);
        } catch (GuzzleException $exception) {
            throw new UptimeKumaException($exception->getMessage(), (int) $exception->getCode(), $exception);
        }

        return $this->normalizeResponse($response);
    }

    /**
     * Normalize the HTTP response.
     *
     * @throws UptimeKumaException
     */
    protected function normalizeResponse(ResponseInterface $response): array
    {
        $status = $response->getStatusCode();
        $contents = (string) $response->getBody();
        $data = $contents !== '' ? json_decode($contents, true) : [];

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new UptimeKumaException('Unable to decode JSON response from Uptime Kuma.');
        }

        if ($status >= 400) {
            $message = $data['msg'] ?? $data['message'] ?? $response->getReasonPhrase();
            if ($status === 401) {
                throw new AuthenticationException($message, $status);
            }

            throw new UptimeKumaException($message, $status);
        }

        if (isset($data['ok']) && $data['ok'] === false) {
            $message = $data['msg'] ?? 'The Uptime Kuma server rejected the request.';
            throw new UptimeKumaException($message);
        }

        return $data;
    }
}
