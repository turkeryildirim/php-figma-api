<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\LibraryAnalyticsEndpoint;
use Turker\FigmaAPI\FigmaClient;

$libraryFileKey = 'my-library-file-key';

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new LibraryAnalyticsEndpoint($fc);

// Component actions (insertions & detachments) and usages.
$componentActions = $endpoint->fetchComponentActions(
    $libraryFileKey,
    groupBy: 'component',
    startDate: '2026-01-01',
    endDate: '2026-01-31'
);
$componentRows    = $componentActions->rows;
$hasNextPage      = $componentActions->nextPage;
$nextCursor       = $componentActions->cursor;

$componentUsages = $endpoint->fetchComponentUsages($libraryFileKey, groupBy: 'file');

// Style & variable actions and usages.
$styleActions    = $endpoint->fetchStyleActions($libraryFileKey, groupBy: 'style');
$styleUsages     = $endpoint->fetchStyleUsages($libraryFileKey, groupBy: 'file');
$variableActions = $endpoint->fetchVariableActions($libraryFileKey, groupBy: 'variable');
$variableUsages  = $endpoint->fetchVariableUsages($libraryFileKey, groupBy: 'file');
