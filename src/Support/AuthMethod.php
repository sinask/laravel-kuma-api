<?php

namespace UptimeKuma\LaravelApi\Support;

/**
 * Authentication methods for monitors.
 */
enum AuthMethod: string
{
    /**
     * No authentication.
     */
    case NONE = '';

    /**
     * HTTP Basic Authentication.
     */
    case HTTP_BASIC = 'basic';

    /**
     * NTLM Authentication.
     */
    case NTLM = 'ntlm';

    /**
     * mTLS (Mutual TLS) Authentication.
     */
    case MTLS = 'mtls';

    /**
     * OAuth2: Client Credentials.
     */
    case OAUTH2_CC = 'oauth2-cc';
}
