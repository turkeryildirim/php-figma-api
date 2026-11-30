<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\AiUsageEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\AiUsage\AiUsageDailyResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\AiUsage\AiUsageDailyRowType;
use TypeError;

final class AiUsageTest extends AbstractBaseTestCase
{
    public function testFetchDailyUsageHappyPath(): void
    {
        $json = '{"rows":[{"plan_id":"p1","user_id":"u1","user_email":"u@example.com","day":"2026-01-10","editor_type":"design","seat_credits_sum":5,"plan_credits_sum":2,"workspace_id":"w1","workspace_name":"Main","team_id":"t1","team_name":"Design","license_group_id":"lg1","license_group_name":"Core","metering_period_start":"2026-01-01","metering_period_end":"2026-02-01"}],"next_cursor":"c2","has_next_page":true}';
        $this->successResponse($json);

        $endpoint = new AiUsageEndpoint($this->httpClient);
        $res      = $endpoint->fetchDailyUsage('2026-01-01', '2026-01-31', 'u@example.com', 50, 'c1');

        $this->assertInstanceOf(AiUsageDailyResponse::class, $res);
        $this->assertSame('/v1/ai_usage/daily', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame(
            'start_date=2026-01-01&end_date=2026-01-31&user_email=' . urlencode('u@example.com') . '&limit=50&cursor=c1',
            $this->mock->getLastRequest()?->getUri()->getQuery()
        );
        $this->assertSame('c2', $res->nextCursor);
        $this->assertTrue($res->hasNextPage);
        $this->assertInstanceOf(AiUsageDailyRowType::class, $res->rows[0]);
        $this->assertSame('p1', $res->rows[0]->planId);
        $this->assertSame(5, $res->rows[0]->seatCreditsSum);
        $this->assertSame(2, $res->rows[0]->planCreditsSum);
    }

    public function testSadPathsEmptyAndException(): void
    {
        $empty = AiUsageDailyResponse::build([]);
        $this->assertNull($empty->rows);
        $this->assertNull($empty->nextCursor);
        $this->assertNull($empty->hasNextPage);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new AiUsageEndpoint($this->httpClient))->fetchDailyUsage('2026-01-01', '2026-01-31');
    }

    public function testInvalidRowPlanIdThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new AiUsageDailyRowType(['plan_id' => 123]);
    }
}
