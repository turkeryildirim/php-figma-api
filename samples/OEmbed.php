<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\OEmbedEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new OEmbedEndpoint($fc);

$response = $endpoint->fetchOEmbed(
    url: 'https://www.figma.com/design/my-file-key/Design-System',
    maxWidth: 800,
    maxHeight: 450
);

$title        = $response->title;
$embedHtml    = $response->html;
$thumbnailUrl = $response->thumbnailUrl;
$width        = $response->width;
$height       = $response->height;
