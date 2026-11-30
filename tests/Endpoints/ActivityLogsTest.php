<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\ActivityLogsEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\ActivityLogs\ActivityLogsResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\ActivityLog\ActivityLogType;
use TypeError;

final class ActivityLogsTest extends AbstractBaseTestCase
{
    public function testFetchActivityLogsHappyPath(): void
    {
        $json = '{"status":200,"error":false,"meta":{"activity_logs":[{"id":"log-1","timestamp":1700000000,"actor":{"type":"user","id":"u1","name":"Jane"},"action":{"type":"org_user_create","details":{}},"entity":{"type":"user","id":"u2"},"context":{"client_name":"web","ip_address":"127.0.0.1","is_figma_support_team_action":false,"org_id":"org-1","team_id":null}}],"cursor":"cur-1","next_page":true}}';
        $this->successResponse($json);

        $endpoint = new ActivityLogsEndpoint($this->httpClient);
        $res      = $endpoint->fetchActivityLogs(['org_user_create', 'org_user_delete'], 100, 200, 50, 'desc', 'cur-0');

        $this->assertInstanceOf(ActivityLogsResponse::class, $res);
        $this->assertSame('/v1/activity_logs', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame(
            'events=' . urlencode('org_user_create,org_user_delete') . '&start_time=100&end_time=200&limit=50&order=desc&cursor=cur-0',
            $this->mock->getLastRequest()?->getUri()->getQuery()
        );
        $this->assertSame(200, $res->status);
        $this->assertFalse($res->error);
        $this->assertTrue($res->nextPage);
        $this->assertSame('cur-1', $res->cursor);
        $this->assertInstanceOf(ActivityLogType::class, $res->activityLogs[0]);
        $this->assertSame('log-1', $res->activityLogs[0]->id);
        $this->assertSame(1700000000, $res->activityLogs[0]->timestamp);
    }

    public function testSadPathsEmptyAndException(): void
    {
        $empty = ActivityLogsResponse::build([]);
        $this->assertNull($empty->activityLogs);
        $this->assertNull($empty->cursor);
        $this->assertNull($empty->nextPage);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new ActivityLogsEndpoint($this->httpClient))->fetchActivityLogs();
    }

    public function testInvalidLogActorThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new ActivityLogType(['id' => 'log-1', 'actor' => 'invalid']);
    }
}
