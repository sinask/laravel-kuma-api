<?php

namespace UptimeKuma\LaravelApi\Data;

use UptimeKuma\LaravelApi\Support\AuthMethod;
use UptimeKuma\LaravelApi\Support\MonitorStatus;
use UptimeKuma\LaravelApi\Support\MonitorType;

/**
 * Data Transfer Object for Monitor entities.
 */
class Monitor
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?MonitorType $type = null,
        public readonly ?string $url = null,
        public readonly ?string $method = null,
        public readonly ?string $hostname = null,
        public readonly ?int $port = null,
        public readonly ?int $interval = null,
        public readonly ?int $retryInterval = null,
        public readonly ?int $resendInterval = null,
        public readonly ?int $maxretries = null,
        public readonly ?int $timeout = null,
        public readonly ?bool $upsideDown = null,
        public readonly ?int $parent = null,
        public readonly ?string $keyword = null,
        public readonly ?bool $keywordIgnoreCase = null,
        public readonly ?string $invertKeyword = null,
        public readonly ?string $expiryNotification = null,
        public readonly ?bool $ignoreTls = null,
        public readonly ?int $maxredirects = null,
        public readonly ?string $acceptedStatuscodes = null,
        public readonly ?string $proxyId = null,
        public readonly ?string $body = null,
        public readonly ?string $headers = null,
        public readonly ?AuthMethod $authMethod = null,
        public readonly ?string $tlsCert = null,
        public readonly ?string $tlsKey = null,
        public readonly ?string $tlsCa = null,
        public readonly ?string $basicAuthUser = null,
        public readonly ?string $basicAuthPass = null,
        public readonly ?string $authDomain = null,
        public readonly ?string $authWorkstation = null,
        public readonly ?string $oauth2TokenUrl = null,
        public readonly ?string $oauth2ClientId = null,
        public readonly ?string $oauth2ClientSecret = null,
        public readonly ?string $oauth2Scope = null,
        public readonly ?string $oauth2AuthMethod = null,
        public readonly ?string $mqttTopic = null,
        public readonly ?string $mqttUsername = null,
        public readonly ?string $mqttPassword = null,
        public readonly ?string $mqttSuccessMessage = null,
        public readonly ?string $databaseConnectionString = null,
        public readonly ?string $databaseQuery = null,
        public readonly ?string $dockerContainer = null,
        public readonly ?int $dockerHost = null,
        public readonly ?string $radiusUsername = null,
        public readonly ?string $radiusPassword = null,
        public readonly ?string $radiusSecret = null,
        public readonly ?string $radiusCalledStationId = null,
        public readonly ?string $radiusCallingStationId = null,
        public readonly ?string $game = null,
        public readonly ?string $gamedigGivenPortOnly = null,
        public readonly ?string $grpcUrl = null,
        public readonly ?bool $grpcEnableTls = null,
        public readonly ?string $grpcServiceName = null,
        public readonly ?string $grpcMethod = null,
        public readonly ?string $grpcProtobuf = null,
        public readonly ?string $grpcBody = null,
        public readonly ?string $grpcMetadata = null,
        public readonly ?string $jsonPath = null,
        public readonly ?string $expectedValue = null,
        public readonly ?string $kafkaProducerTopic = null,
        public readonly ?string $kafkaProducerBrokers = null,
        public readonly ?bool $kafkaProducerSsl = null,
        public readonly ?bool $kafkaProducerAllowAutoTopicCreation = null,
        public readonly ?string $kafkaProducerSaslOptions = null,
        public readonly ?string $kafkaProducerMessage = null,
        public readonly ?string $dns_resolve_server = null,
        public readonly ?string $dns_resolve_type = null,
        public readonly ?bool $active = null,
        public readonly ?bool $forceInactive = null,
        public readonly ?string $pushToken = null,
        public readonly ?MonitorStatus $status = null,
        public readonly ?array $tags = null,
        public readonly ?array $notificationIDList = null,
        public readonly ?array $childrenIDs = null,
    ) {}

    /**
     * Create a Monitor instance from an array.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            type: isset($data['type']) ? MonitorType::tryFrom($data['type']) : null,
            url: $data['url'] ?? null,
            method: $data['method'] ?? null,
            hostname: $data['hostname'] ?? null,
            port: $data['port'] ?? null,
            interval: $data['interval'] ?? null,
            retryInterval: $data['retryInterval'] ?? null,
            resendInterval: $data['resendInterval'] ?? null,
            maxretries: $data['maxretries'] ?? null,
            timeout: $data['timeout'] ?? null,
            upsideDown: $data['upsideDown'] ?? null,
            parent: $data['parent'] ?? null,
            keyword: $data['keyword'] ?? null,
            keywordIgnoreCase: $data['keywordIgnoreCase'] ?? null,
            invertKeyword: $data['invertKeyword'] ?? null,
            expiryNotification: $data['expiryNotification'] ?? null,
            ignoreTls: $data['ignoreTls'] ?? null,
            maxredirects: $data['maxredirects'] ?? null,
            acceptedStatuscodes: is_array($data['accepted_statuscodes'] ?? null)
                ? implode(',', $data['accepted_statuscodes'])
                : ($data['accepted_statuscodes'] ?? null),
            proxyId: $data['proxyId'] ?? null,
            body: $data['body'] ?? null,
            headers: $data['headers'] ?? null,
            authMethod: isset($data['authMethod']) ? AuthMethod::tryFrom($data['authMethod']) : null,
            tlsCert: $data['tlsCert'] ?? null,
            tlsKey: $data['tlsKey'] ?? null,
            tlsCa: $data['tlsCa'] ?? null,
            basicAuthUser: $data['basic_auth_user'] ?? $data['basicAuthUser'] ?? null,
            basicAuthPass: $data['basic_auth_pass'] ?? $data['basicAuthPass'] ?? null,
            authDomain: $data['authDomain'] ?? null,
            authWorkstation: $data['authWorkstation'] ?? null,
            oauth2TokenUrl: $data['oauth2TokenUrl'] ?? null,
            oauth2ClientId: $data['oauth2ClientId'] ?? null,
            oauth2ClientSecret: $data['oauth2ClientSecret'] ?? null,
            oauth2Scope: $data['oauth2Scope'] ?? null,
            oauth2AuthMethod: $data['oauth2AuthMethod'] ?? null,
            mqttTopic: $data['mqttTopic'] ?? null,
            mqttUsername: $data['mqttUsername'] ?? null,
            mqttPassword: $data['mqttPassword'] ?? null,
            mqttSuccessMessage: $data['mqttSuccessMessage'] ?? null,
            databaseConnectionString: $data['databaseConnectionString'] ?? null,
            databaseQuery: $data['databaseQuery'] ?? null,
            dockerContainer: $data['docker_container'] ?? $data['dockerContainer'] ?? null,
            dockerHost: $data['docker_host'] ?? $data['dockerHost'] ?? null,
            radiusUsername: $data['radiusUsername'] ?? null,
            radiusPassword: $data['radiusPassword'] ?? null,
            radiusSecret: $data['radiusSecret'] ?? null,
            radiusCalledStationId: $data['radiusCalledStationId'] ?? null,
            radiusCallingStationId: $data['radiusCallingStationId'] ?? null,
            game: $data['game'] ?? null,
            gamedigGivenPortOnly: $data['gamedigGivenPortOnly'] ?? null,
            grpcUrl: $data['grpcUrl'] ?? null,
            grpcEnableTls: $data['grpcEnableTls'] ?? null,
            grpcServiceName: $data['grpcServiceName'] ?? null,
            grpcMethod: $data['grpcMethod'] ?? null,
            grpcProtobuf: $data['grpcProtobuf'] ?? null,
            grpcBody: $data['grpcBody'] ?? null,
            grpcMetadata: $data['grpcMetadata'] ?? null,
            jsonPath: $data['jsonPath'] ?? null,
            expectedValue: $data['expectedValue'] ?? null,
            kafkaProducerTopic: $data['kafkaProducerTopic'] ?? null,
            kafkaProducerBrokers: $data['kafkaProducerBrokers'] ?? null,
            kafkaProducerSsl: $data['kafkaProducerSsl'] ?? null,
            kafkaProducerAllowAutoTopicCreation: $data['kafkaProducerAllowAutoTopicCreation'] ?? null,
            kafkaProducerSaslOptions: $data['kafkaProducerSaslOptions'] ?? null,
            kafkaProducerMessage: $data['kafkaProducerMessage'] ?? null,
            dns_resolve_server: $data['dns_resolve_server'] ?? null,
            dns_resolve_type: $data['dns_resolve_type'] ?? null,
            active: $data['active'] ?? null,
            forceInactive: $data['forceInactive'] ?? null,
            pushToken: $data['pushToken'] ?? null,
            status: isset($data['status']) ? MonitorStatus::tryFrom($data['status']) : null,
            tags: $data['tags'] ?? null,
            notificationIDList: $data['notificationIDList'] ?? null,
            childrenIDs: $data['childrenIDs'] ?? null,
        );
    }

    /**
     * Convert the Monitor to an array.
     */
    public function toArray(): array
    {
        $data = [];

        foreach (get_object_vars($this) as $key => $value) {
            if ($value !== null) {
                if ($value instanceof \BackedEnum) {
                    $data[$key] = $value->value;
                } else {
                    $data[$key] = $value;
                }
            }
        }

        return $data;
    }

    /**
     * Create a new Monitor with modified attributes.
     */
    public function with(array $attributes): self
    {
        return new self(...array_merge($this->toArray(), $attributes));
    }
}
