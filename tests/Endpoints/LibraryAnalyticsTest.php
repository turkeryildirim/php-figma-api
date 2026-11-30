<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\LibraryAnalyticsEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\LibraryAnalytics\LibraryAnalyticsResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use TypeError;

final class LibraryAnalyticsTest extends AbstractBaseTestCase
{
    public function testFetchAllAnalyticsEndpointsHappyPaths(): void
    {
        $json     = '{"rows":[{"week":"2026-01-05","insertions":12}],"next_page":true,"cursor":"c-next"}';
        $endpoint = new LibraryAnalyticsEndpoint($this->httpClient);

        $methods = [
            ['fetchComponentActions', ['fk', 'c1', 'component', '2026-01-01', '2026-01-31'], '/v1/analytics/libraries/fk/component/actions', 'cursor=c1&group_by=component&start_date=2026-01-01&end_date=2026-01-31'],
            ['fetchComponentUsages', ['fk', 'c1', 'file'], '/v1/analytics/libraries/fk/component/usages', 'cursor=c1&group_by=file'],
            ['fetchStyleActions', ['fk', null, 'team'], '/v1/analytics/libraries/fk/style/actions', 'group_by=team'],
            ['fetchStyleUsages', ['fk', null, 'style'], '/v1/analytics/libraries/fk/style/usages', 'group_by=style'],
            ['fetchVariableActions', ['fk', null, 'variable'], '/v1/analytics/libraries/fk/variable/actions', 'group_by=variable'],
            ['fetchVariableUsages', ['fk', null, 'file'], '/v1/analytics/libraries/fk/variable/usages', 'group_by=file'],
        ];

        foreach ($methods as [$method, $args, $expectedPath, $expectedQuery]) {
            $this->successResponse($json);
            $result = $endpoint->{$method}(...$args);
            $this->assertInstanceOf(LibraryAnalyticsResponse::class, $result);
            $this->assertSame($expectedPath, $this->mock->getLastRequest()?->getUri()->getPath());
            $this->assertSame($expectedQuery, $this->mock->getLastRequest()?->getUri()->getQuery());
            $this->assertTrue($result->nextPage);
            $this->assertSame('c-next', $result->cursor);
            $this->assertCount(1, $result->rows);
        }
    }

    public function testSadPathsEmptyAndException(): void
    {
        $empty = LibraryAnalyticsResponse::build([]);
        $this->assertNull($empty->rows);
        $this->assertNull($empty->nextPage);
        $this->assertNull($empty->cursor);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new LibraryAnalyticsEndpoint($this->httpClient))->fetchComponentActions('fk');
    }

    public function testInvalidRowsThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        LibraryAnalyticsResponse::build(['rows' => 'invalid']);
    }
}
