<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\DeveloperLogsEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\DeveloperLogs\DeveloperLogsResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\DeveloperLog\DeveloperLogType;
use TypeError;

final class DeveloperLogsTest extends AbstractBaseTestCase
{
    public function testFetchDeveloperLogsHappyPath(): void
    {
        $json = '{"status":200,"error":false,"meta":{"items":[{"uuid":"uuid-1","timestamp":"2026-01-01T00:00:00Z","action":{"event_name":"getFile","event_source":"rest_api"},"actor":{"user_id":"u1","token_name":"CI","token_type":"developer_token"},"resource":{"id_or_key":"fk-1","type":"file","org_id":"o-1"},"context":{"ip_address":"127.0.0.1"}}],"cursor":"next-c","has_more":true}}';
        $this->successResponse($json);

        $endpoint = new DeveloperLogsEndpoint($this->httpClient);
        $res      = $endpoint->fetchDeveloperLogs('developer_token', null, 'CI', 'a@b.com', '127.0.0.1', 'rest_api', 'last_7d', 10, 'c0');

        $this->assertInstanceOf(DeveloperLogsResponse::class, $res);
        $this->assertSame('/v1/developer_logs', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('post', $this->mock->getLastRequest()?->getMethod());
        $this->assertSame(200, $res->status);
        $this->assertFalse($res->error);
        $this->assertTrue($res->hasMore);
        $this->assertSame('next-c', $res->cursor);
        $this->assertInstanceOf(DeveloperLogType::class, $res->items[0]);
        $this->assertSame('uuid-1', $res->items[0]->uuid);
    }

    public function testSadPathsEmptyAndException(): void
    {
        $empty = DeveloperLogsResponse::build([]);
        $this->assertNull($empty->items);
        $this->assertNull($empty->cursor);
        $this->assertNull($empty->hasMore);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new DeveloperLogsEndpoint($this->httpClient))->fetchDeveloperLogs();
    }

    public function testInvalidUuidThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new DeveloperLogType(['uuid' => 123]);
    }
}
