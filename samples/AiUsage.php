<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\AiUsageEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fc       = FigmaClient::factory()->getWithApiKey('my-plan-access-token');
$endpoint = new AiUsageEndpoint($fc);

$response = $endpoint->fetchDailyUsage(
    startDate: '2026-01-01',
    endDate: '2026-01-31',
    limit: 100
);

foreach ($response->rows ?? [] as $row) {
    $userEmail      = $row->userEmail;
    $day            = $row->day;
    $editorType     = $row->editorType;
    $seatCreditsSum = $row->seatCreditsSum;
    $planCreditsSum = $row->planCreditsSum;
}

$nextCursor  = $response->nextCursor;
$hasNextPage = $response->hasNextPage;
