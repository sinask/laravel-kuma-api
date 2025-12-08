<?php

namespace UptimeKuma\LaravelApi\Facades;

use Illuminate\Support\Facades\Facade;
use UptimeKuma\LaravelApi\Http\UptimeKumaClient;

/**
 * @method static UptimeKumaClient usingToken(?string $token)
 * @method static string|null token()
 * @method static string baseUrl()
 *
 * Authentication
 * @method static array login(?string $username = null, ?string $password = null, ?string $twoFactorToken = null)
 * @method static array loginByToken(string $token)
 * @method static void logout()
 * @method static array info()
 *
 * Monitors
 * @method static array monitors()
 * @method static array monitor(int $monitorId)
 * @method static array createMonitor(array $attributes)
 * @method static array updateMonitor(int $monitorId, array $attributes)
 * @method static void deleteMonitor(int $monitorId)
 * @method static array pauseMonitor(int $monitorId)
 * @method static array resumeMonitor(int $monitorId)
 * @method static array heartbeats(int $monitorId, int $hours = 24)
 * @method static array importantHeartbeats(int $monitorId)
 * @method static array sendHeartbeat(string $pushToken, ?string $status = null, ?string $msg = null, ?int $ping = null)
 * @method static array avgPing()
 * @method static array uptime()
 * @method static array certInfo()
 *
 * Tags
 * @method static array tags()
 * @method static array tag(int $tagId)
 * @method static array createTag(string $name, string $color = '#000000')
 * @method static array updateTag(int $tagId, array $attributes)
 * @method static void deleteTag(int $tagId)
 * @method static array addMonitorTag(int $tagId, int $monitorId, string $value = '')
 * @method static void deleteMonitorTag(int $tagId, int $monitorId, string $value = '')
 *
 * Notifications
 * @method static array notifications()
 * @method static array notification(int $notificationId)
 * @method static array createNotification(array $attributes)
 * @method static array updateNotification(int $notificationId, array $attributes)
 * @method static void deleteNotification(int $notificationId)
 * @method static array testNotification(array $attributes)
 * @method static array checkApprise()
 *
 * Proxies
 * @method static array proxies()
 * @method static array proxy(int $proxyId)
 * @method static array createProxy(array $attributes)
 * @method static array updateProxy(int $proxyId, array $attributes)
 * @method static void deleteProxy(int $proxyId)
 *
 * Status Pages
 * @method static array statusPages()
 * @method static array statusPage(string $slug)
 * @method static array createStatusPage(string $slug, string $title)
 * @method static array updateStatusPage(string $slug, array $attributes)
 * @method static void deleteStatusPage(string $slug)
 * @method static array postIncident(string $slug, string $title, string $content, string $style = 'info')
 * @method static array unpinIncident(string $slug)
 *
 * Maintenance
 * @method static array maintenances()
 * @method static array maintenance(int $maintenanceId)
 * @method static array createMaintenance(array $attributes)
 * @method static array updateMaintenance(int $maintenanceId, array $attributes)
 * @method static void deleteMaintenance(int $maintenanceId)
 * @method static array pauseMaintenance(int $maintenanceId)
 * @method static array resumeMaintenance(int $maintenanceId)
 * @method static array maintenanceMonitors(int $maintenanceId)
 * @method static array maintenanceStatusPages(int $maintenanceId)
 *
 * Docker Hosts
 * @method static array dockerHosts()
 * @method static array dockerHost(int $dockerHostId)
 * @method static array createDockerHost(array $attributes)
 * @method static array updateDockerHost(int $dockerHostId, array $attributes)
 * @method static void deleteDockerHost(int $dockerHostId)
 * @method static array testDockerHost(array $attributes)
 *
 * API Keys
 * @method static array apiKeys()
 * @method static array createApiKey(string $name, ?string $expires = null, bool $active = true)
 * @method static void deleteApiKey(int $apiKeyId)
 *
 * Settings
 * @method static array settings()
 * @method static array updateSettings(array $settings)
 * @method static array changePassword(string $currentPassword, string $newPassword)
 *
 * Database
 * @method static array databaseSize()
 * @method static array shrinkDatabase()
 * @method static array exportBackup()
 * @method static array importBackup(array $data)
 * @method static array clearEvents()
 * @method static array clearStatistics()
 *
 * Two-Factor Authentication
 * @method static array prepare2FA(string $password)
 * @method static array verify2FA(string $token)
 * @method static array save2FA(string $password)
 * @method static array disable2FA(string $password)
 * @method static array status2FA()
 *
 * @see \UptimeKuma\LaravelApi\Http\UptimeKumaClient
 */
class UptimeKuma extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'uptime-kuma';
    }
}
