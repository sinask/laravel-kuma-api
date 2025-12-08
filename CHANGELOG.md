## Changelog

### Unreleased

#### Features
- Add Laravel 12 compatibility
- Bump minimum PHP requirement to 8.2+

### v2.0.0

#### Features
- Complete rewrite as a Laravel-ready Composer package with HTTP-based client and facade
- **Comprehensive API Coverage:**
  - Full CRUD operations for monitors, notifications, proxies, tags
  - Status page management with incident posting/unpinning
  - Maintenance window scheduling and management
  - Docker host integration
  - API key management
  - 2FA support (prepare, verify, save, disable, status)
  - Database operations (size, shrink, backup, restore, clear events/statistics)
  - Metrics endpoints (avgPing, uptime, certInfo, heartbeats)
  - Settings management and password change
- **Data Transfer Objects (DTOs):**
  - Monitor, Notification, Proxy, Tag, StatusPage, Incident
  - Maintenance, Heartbeat, DockerHost, ApiKey
  - All DTOs include `fromArray()` and `toArray()` methods
- **Strongly-typed PHP 8.1+ Enums:**
  - MonitorType (22 monitor types: HTTP, PING, PORT, DNS, MQTT, databases, etc.)
  - MonitorStatus (PAUSED, UP, DOWN, PENDING, UNKNOWN)
  - NotificationType (53+ notification providers)
  - AuthMethod (NONE, HTTP_BASIC, NTLM, MTLS, OAUTH2_CC)
  - ProxyProtocol (HTTP, HTTPS, SOCKS, SOCKS4, SOCKS5, SOCKS5H)
  - MaintenanceStrategy (MANUAL, SINGLE, RECURRING_INTERVAL, RECURRING_WEEKDAY, RECURRING_DAY_OF_MONTH, CRON)
  - IncidentStyle (INFO, WARNING, DANGER, PRIMARY, LIGHT, DARK)
  - DockerType (SOCKET, TCP)
  - HttpMethod (GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS)
  - DnsRecordType (A, AAAA, CAA, CNAME, MX, NS, PTR, SOA, SRV, TXT)
- **Laravel Integration:**
  - Service provider with deferred loading
  - Configuration publishing support
  - Facade with comprehensive PHPDoc method hints for IDE autocomplete
  - Dependency injection support
- **Developer Experience:**
  - Auto-authentication with configured credentials
  - Immutable `usingToken()` method for token-based authentication
  - Comprehensive README documentation with examples
  - Mocked HTTP test suite for client and DTOs

### Release 1.2.1

#### Bugfixes
- drop first info event without a version

### Release 1.2.0

#### Features
- add support for uptime kuma 1.23.0 and 1.23.1

#### Bugfixes
- remove `name` from maintenance monitors and status pages
- rstip url globally
- convert sendUrl from bool to int
- validate accepted status codes types

### Release 1.1.0

#### Features
- add support for uptime kuma 1.22.0 and 1.22.1

### Release 1.0.1

#### Bugfixes
- fix ValueError if monitor authMethod is None

### Release 1.0.0

#### Features
- add `ssl_verify` parameter
- add `wait_events` parameter
- implement context manager for UptimeKumaApi class
- drop Python 3.6 support
- implement `get_monitor_status` helper method
- implement timeouts for all methods (`timeout` parameter)
- add support for uptime kuma 1.21.3
- drop support for Uptime Kuma versions < 1.21.3
- check for required notification arguments
- raise exception when deleting an element that does not exist
- replace raw return values with enum values

#### Bugfixes
- adjust monitor `status` type to allow all used values
- fix memory leak

#### BREAKING CHANGES
- Python 3.7+ required
- maintenance parameter `timezone` renamed to `timezoneOption`
- Removed the `wait_timeout` parameter. Use the new `timeout` parameter instead. The `timeout` parameter specifies how many seconds the client should wait for the connection, an expected event or a server response.
- changed return values of methods `get_heartbeats`, `get_important_heartbeats`, `avg_ping`, `uptime`, `cert_info`
- Uptime Kuma versions < 1.21.3 are not supported in uptime-kuma-api 1.0.0+
- Removed the `get_heartbeat` method. This method was never intended to retrieve information. Use `get_heartbeats` or `get_important_heartbeats` instead.
- Types of return values changed to enum values:
  - monitor: `type` (str -> MonitorType), `status` (bool -> MonitorStatus), `authMethod` (str -> AuthMethod)
  - notification: `type` (str -> NotificationType)
  - docker host: `dockerType` (str -> DockerType)
  - status page: `style` (str -> IncidentStyle)
  - maintenance: `strategy` (str -> MaintenanceStrategy)
  - proxy: `protocol` (str -> ProxyProtocol)

### Release 0.13.0

#### Feature
- add support for uptime kuma 1.21.2
- implement custom socketio headers

#### Bugfix
- do not wait for events that have already arrived

### Release 0.12.0

#### Feature
- add support for uptime kuma 1.21.1

### Release 0.11.0

#### Feature
- add support for uptime kuma 1.21.0
