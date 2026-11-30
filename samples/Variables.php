<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\VariablesEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fileKey = 'my-file-key';

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new VariablesEndpoint($fc);

// Fetch local variables and collections in a file.
$local = $endpoint->fetchLocalVariables($fileKey);
foreach ($local->variables ?? [] as $variableId => $variable) {
    $name         = $variable->name;
    $resolvedType = $variable->resolvedType;
    $valuesByMode = $variable->valuesByMode;
}

foreach ($local->variableCollections ?? [] as $collectionId => $collection) {
    $collectionName = $collection->name;
    $defaultModeId  = $collection->defaultModeId;
}

// Fetch published variables from the file.
$published = $endpoint->fetchPublishedVariables($fileKey);

// Bulk create, update, or delete local variables.
$modified  = $endpoint->modifyVariables($fileKey, [
    'variableCollections' => [
        ['action' => 'CREATE', 'id' => 'temp_collection', 'name' => 'Brand Colors'],
    ],
    'variables' => [
        [
            'action'               => 'CREATE',
            'id'                   => 'temp_var',
            'name'                 => 'primary',
            'variableCollectionId' => 'temp_collection',
            'resolvedType'         => 'COLOR',
        ],
    ],
]);
$tempIdMap = $modified->tempIdToRealId;
