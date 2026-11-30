<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\Webhooks\WebhookRequestsResponse;
use Turker\FigmaAPI\Responses\Webhooks\WebhookResponse;
use Turker\FigmaAPI\Responses\Webhooks\WebhooksResponse;

/**
 * https://developers.figma.com/docs/rest-api/webhooks-endpoints/
 */
final class WebhooksEndpoint extends BaseEndpoint
{
    public function fetchWebhooks(
        ?string $context = null,
        ?string $contextId = null,
        ?string $planApiId = null,
        ?string $cursor = null
    ): WebhooksResponse {
        $params = $this->filterParams([
            'context' => $context,
            'context_id' => $contextId,
            'plan_api_id' => $planApiId,
            'cursor' => $cursor,
        ]);
        $data   = $this->client->get('v2/webhooks', $params);
        return WebhooksResponse::build($data);
    }

    public function createWebhook(
        string $eventType,
        string $endpoint,
        string $passcode,
        ?string $context = null,
        ?string $contextId = null,
        ?string $teamId = null,
        ?string $status = null,
        ?string $description = null
    ): WebhookResponse {
        $body = $this->filterParams([
            'event_type' => $eventType,
            'endpoint' => $endpoint,
            'passcode' => $passcode,
            'context' => $context,
            'context_id' => $contextId,
            'team_id' => $teamId,
            'status' => $status,
            'description' => $description,
        ], false);
        $data = $this->client->post('v2/webhooks', $body);
        return WebhookResponse::build($data);
    }

    public function fetchWebhook(string $webhookId): WebhookResponse
    {
        $data = $this->client->get('v2/webhooks/' . $webhookId);
        return WebhookResponse::build($data);
    }

    public function updateWebhook(
        string $webhookId,
        ?string $eventType = null,
        ?string $endpoint = null,
        ?string $passcode = null,
        ?string $status = null,
        ?string $description = null
    ): WebhookResponse {
        $body = $this->filterParams([
            'event_type' => $eventType,
            'endpoint' => $endpoint,
            'passcode' => $passcode,
            'status' => $status,
            'description' => $description,
        ], false);
        $data = $this->client->put('v2/webhooks/' . $webhookId, $body);
        return WebhookResponse::build($data);
    }

    public function deleteWebhook(string $webhookId): WebhookResponse
    {
        $data = $this->client->delete('v2/webhooks/' . $webhookId);
        return WebhookResponse::build($data);
    }

    public function fetchWebhookRequests(string $webhookId): WebhookRequestsResponse
    {
        $data = $this->client->get('v2/webhooks/' . $webhookId . '/requests');
        return WebhookRequestsResponse::build($data);
    }
}
