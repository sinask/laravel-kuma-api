<?php

namespace UptimeKuma\LaravelApi\Support;

/**
 * Incident styling options for status pages.
 */
enum IncidentStyle: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case DANGER = 'danger';
    case PRIMARY = 'primary';
    case LIGHT = 'light';
    case DARK = 'dark';
}
