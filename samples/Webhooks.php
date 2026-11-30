<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\WebhooksEndpoint;
use Turker\FigmaAPI\Enums\Webhook\WebhookEventEnum;
use Turker\FigmaAPI\Enums\Webhook\WebhookStatusEnum;
use Turker\FigmaAPI\FigmaClient;

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new WebhooksEndpoint($fc);

// List webhooks filtered by context.
$list = $endpoint->fetchWebhooks(context: 'team', contextId: 'my-team-id');
foreach ($list->webhooks ?? [] as $webhook) {
    $id     = $webhook->id;
    $event  = $webhook->eventType;
    $status = $webhook->status;
}

// Create a webhook subscription (v2).
$created   = $endpoint->createWebhook(
    eventType: WebhookEventEnum::FILE_UPDATE->value,
    endpoint: 'https://example.com/figma-webhook',
    passcode: 'my-secret-passcode',
    context: 'team',
    contextId: 'my-team-id',
    status: WebhookStatusEnum::ACTIVE->value,
    description: 'Sync file updates'
);
$webhookId = $created->webhook->id;

// Fetch a single webhook and its delivery request history.
$single   = $endpoint->fetchWebhook($webhookId);
$requests = $endpoint->fetchWebhookRequests($webhookId);

// Pause and later delete the webhook.
$paused  = $endpoint->updateWebhook($webhookId, status: WebhookStatusEnum::PAUSED->value);
$deleted = $endpoint->deleteWebhook($webhookId);
