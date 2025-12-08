<?php

namespace UptimeKuma\LaravelApi\Support;

/**
 * Notification provider types.
 *
 * Uptime Kuma supports over 50 notification providers.
 */
enum NotificationType: string
{
    case ALERTA = 'alerta';
    case ALERTNOW = 'AlertNow';
    case ALIYUNSMS = 'AliyunSMS';
    case APPRISE = 'apprise';
    case BARK = 'Bark';
    case CLICKSENDSMS = 'clicksendsms';
    case DINGDING = 'DingDing';
    case DISCORD = 'discord';
    case FEISHU = 'Feishu';
    case FLASHDUTY = 'FlashDuty';
    case FREEMOBILE = 'FreeMobile';
    case GOALERT = 'GoAlert';
    case GOOGLECHAT = 'GoogleChat';
    case GORUSH = 'gorush';
    case GOTIFY = 'gotify';
    case HOMEASSISTANT = 'HomeAssistant';
    case KOOK = 'Kook';
    case LINE = 'line';
    case LINENOTIFY = 'LineNotify';
    case LUNASEA = 'lunasea';
    case MATRIX = 'matrix';
    case MATTERMOST = 'mattermost';
    case NOSTR = 'nostr';
    case NTFY = 'ntfy';
    case OCTOPUSH = 'octopush';
    case ONEBOT = 'OneBot';
    case OPSGENIE = 'opsgenie';
    case PAGERDUTY = 'PagerDuty';
    case PAGERTREE = 'PagerTree';
    case PROMOSMS = 'promosms';
    case PUSHBULLET = 'pushbullet';
    case PUSHDEER = 'PushDeer';
    case PUSHOVER = 'pushover';
    case PUSHY = 'pushy';
    case ROCKET_CHAT = 'rocket.chat';
    case SERVERCHAN = 'ServerChan';
    case SERWERSMS = 'serwersms';
    case SIGNAL = 'signal';
    case SLACK = 'slack';
    case SMSC = 'smsc';
    case SMSEAGLE = 'SMSEagle';
    case SMSMANAGER = 'SMSManager';
    case SMTP = 'smtp';
    case SPLUNK = 'Splunk';
    case SQUADCAST = 'squadcast';
    case STACKFIELD = 'stackfield';
    case TEAMS = 'teams';
    case PUSHBYTECHULUS = 'PushByTechulus';
    case TELEGRAM = 'telegram';
    case TWILIO = 'twilio';
    case WEBHOOK = 'webhook';
    case WECOM = 'WeCom';
    case ZOHOCLIQ = 'ZohoCliq';
}
