<?php

namespace UptimeKuma\LaravelApi\Support;

/**
 * Proxy protocol types.
 */
enum ProxyProtocol: string
{
    case HTTPS = 'https';
    case HTTP = 'http';
    case SOCKS = 'socks';
    case SOCKS5 = 'socks5';
    case SOCKS5H = 'socks5h';
    case SOCKS4 = 'socks4';
}
