<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\WebhooksEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\Webhooks\WebhookRequestsResponse;
use Turker\FigmaAPI\Responses\Webhooks\WebhookResponse;
use Turker\FigmaAPI\Responses\Webhooks\WebhooksResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use TypeError;

final class WebhooksTest extends AbstractBaseTestCase
{
    public function testWebhookCrudAndRequestsHappyPaths(): void
    {
        $webhookJson = '{"id":"wh-1","event_type":"FILE_UPDATE","team_id":"t-1","context":"team","context_id":"t-1","plan_api_id":"p-1","status":"ACTIVE","client_id":null,"passcode":"secret","endpoint":"https://example.com/hook","description":"Main hook"}';
        $endpoint    = new WebhooksEndpoint($this->httpClient);

        $this->successResponse('{"webhooks":[' . $webhookJson . '],"pagination":{"next_page":"next"}}');
        $list = $endpoint->fetchWebhooks('team', 't-1', null, 'cur-1');

        $this->assertInstanceOf(WebhooksResponse::class, $list);
        $this->assertSame('/v2/webhooks', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('context=team&context_id=t-1&cursor=cur-1', $this->mock->getLastRequest()?->getUri()->getQuery());
        $this->assertCount(1, $list->webhooks);
        $this->assertSame('next', $list->pagination?->nextPage);

        $this->successResponse($webhookJson);
        $created = $endpoint->createWebhook('FILE_UPDATE', 'https://example.com/hook', 'secret', 'team', 't-1', null, 'ACTIVE', 'Main hook');
        $this->assertInstanceOf(WebhookResponse::class, $created);
        $this->assertSame('FILE_UPDATE', $created->webhook->eventType);
        $this->assertSame('ACTIVE', $created->webhook->status);

        $this->successResponse($webhookJson);
        $fetched = $endpoint->fetchWebhook('wh-1');
        $this->assertSame('/v2/webhooks/wh-1', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('wh-1', $fetched->webhook->id);

        $this->successResponse($webhookJson);
        $updated = $endpoint->updateWebhook('wh-1', 'FILE_COMMENT', 'https://example.com/hook2', null, 'PAUSED');
        $this->assertSame('put', $this->mock->getLastRequest()?->getMethod());
        $this->assertSame('wh-1', $updated->webhook->id);

        $this->successResponse($webhookJson);
        $deleted = $endpoint->deleteWebhook('wh-1');
        $this->assertSame('delete', $this->mock->getLastRequest()?->getMethod());
        $this->assertSame('wh-1', $deleted->webhook->id);

        $this->successResponse('{"requests":[{"webhook_id":"wh-1","request_info":{"id":"req-1","endpoint":"https://example.com","payload":{},"sent_at":"2026-01-01"},"response_info":{"status":"200","received_at":"2026-01-01"},"error_msg":null}]}');
        $requests = $endpoint->fetchWebhookRequests('wh-1');
        $this->assertInstanceOf(WebhookRequestsResponse::class, $requests);
        $this->assertSame('/v2/webhooks/wh-1/requests', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('wh-1', $requests->requests[0]->webhookId);
        $this->assertNull($requests->requests[0]->errorMsg);
    }

    public function testSadPathsInvalidWebhookDataAndApiException(): void
    {
        $emptyList = WebhooksResponse::build([]);
        $this->assertNull($emptyList->webhooks);
        $this->assertNull($emptyList->pagination);

        $invalid = WebhookResponse::build(['id' => 'wh-1', 'event_type' => 'UNKNOWN', 'status' => 'INVALID']);
        $this->assertNull($invalid->webhook->eventType);
        $this->assertNull($invalid->webhook->status);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new WebhooksEndpoint($this->httpClient))->fetchWebhook('missing');
    }

    public function testInvalidWebhookEndpointThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        WebhookResponse::build(['id' => 'wh-1', 'endpoint' => 123]);
    }
}
