<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\DeveloperLogsEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fc       = FigmaClient::factory()->getWithApiKey('my-plan-access-token');
$endpoint = new DeveloperLogsEndpoint($fc);

$response = $endpoint->fetchDeveloperLogs(
    eventSource: 'rest_api',
    dateRange: 'last_7d',
    limit: 25
);

foreach ($response->items ?? [] as $item) {
    $uuid      = $item->uuid;
    $timestamp = $item->timestamp;
    $action    = $item->action;
    $resource  = $item->resource;
}

$nextCursor = $response->cursor;
$hasMore    = $response->hasMore;
