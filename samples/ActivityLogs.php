<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\ActivityLogsEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fc       = FigmaClient::factory()->getWithApiKey('my-enterprise-admin-token');
$endpoint = new ActivityLogsEndpoint($fc);

$response = $endpoint->fetchActivityLogs(
    events: ['org_user_create', 'org_user_delete'],
    limit: 50,
    order: 'desc'
);

foreach ($response->activityLogs ?? [] as $entry) {
    $id        = $entry->id;
    $timestamp = $entry->timestamp;
    $action    = $entry->action;
    $actor     = $entry->actor;
}

$nextCursor = $response->cursor;
$nextPage   = $response->nextPage;
