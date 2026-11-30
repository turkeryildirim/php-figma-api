<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\DevResourcesEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fileKey = 'my-file-key';

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new DevResourcesEndpoint($fc);

// List dev resources attached to nodes in a file.
$list = $endpoint->fetchDevResources($fileKey, nodeIds: ['1:2', '3:4']);
foreach ($list->devResources ?? [] as $resource) {
    $id     = $resource->id;
    $name   = $resource->name;
    $url    = $resource->url;
    $nodeId = $resource->nodeId;
}

// Bulk create dev resources.
$created      = $endpoint->createDevResources([
    [
        'name'     => 'Button Component PR',
        'url'      => 'https://github.com/org/repo/pull/42',
        'file_key' => $fileKey,
        'node_id'  => '1:2',
    ],
]);
$linksCreated = $created->linksCreated;

// Bulk update existing dev resources.
$updated      = $endpoint->updateDevResources([
    [
        'id'   => 'dev-resource-id',
        'name' => 'Button Docs',
        'url'  => 'https://example.com/docs/button',
    ],
]);
$linksUpdated = $updated->linksUpdated;

// Delete a dev resource.
$deleted = $endpoint->deleteDevResource($fileKey, 'dev-resource-id');
$ok      = $deleted->status;
