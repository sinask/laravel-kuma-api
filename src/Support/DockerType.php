<?php

namespace UptimeKuma\LaravelApi\Support;

/**
 * Docker connection types.
 */
enum DockerType: string
{
    /**
     * Socket connection to Docker daemon.
     */
    case SOCKET = 'socket';

    /**
     * TCP connection to Docker daemon.
     */
    case TCP = 'tcp';
}
