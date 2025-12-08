<?php

namespace UptimeKuma\LaravelApi\Support;

/**
 * Maintenance window scheduling strategies.
 */
enum MaintenanceStrategy: string
{
    /**
     * Active/Inactive Manually.
     */
    case MANUAL = 'manual';

    /**
     * Single Maintenance Window.
     */
    case SINGLE = 'single';

    /**
     * Recurring - Interval.
     */
    case RECURRING_INTERVAL = 'recurring-interval';

    /**
     * Recurring - Day of Week.
     */
    case RECURRING_WEEKDAY = 'recurring-weekday';

    /**
     * Recurring - Day of Month.
     */
    case RECURRING_DAY_OF_MONTH = 'recurring-day-of-month';

    /**
     * Cron Expression.
     */
    case CRON = 'cron';
}
