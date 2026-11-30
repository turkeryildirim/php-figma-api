<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\DevResourcesEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\DevResources\CreateDevResourcesResponse;
use Turker\FigmaAPI\Responses\DevResources\DeleteDevResourceResponse;
use Turker\FigmaAPI\Responses\DevResources\DevResourcesResponse;
use Turker\FigmaAPI\Responses\DevResources\UpdateDevResourcesResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\DevResource\DevResourceType;
use TypeError;

final class DevResourcesTest extends AbstractBaseTestCase
{
    public function testDevResourcesCrudHappyPaths(): void
    {
        $itemJson = '{"id":"dr-1","name":"GitHub PR","url":"https://github.com/org/repo/pull/1","file_key":"fk-1","node_id":"1:2"}';
        $endpoint = new DevResourcesEndpoint($this->httpClient);

        $this->successResponse('{"dev_resources":[' . $itemJson . ']}');
        $fetched = $endpoint->fetchDevResources('fk-1', ['1:2', '3:4']);

        $this->assertInstanceOf(DevResourcesResponse::class, $fetched);
        $this->assertSame('node_ids=' . urlencode('1:2,3:4'), $this->mock->getLastRequest()?->getUri()->getQuery());
        $this->assertInstanceOf(DevResourceType::class, $fetched->devResources[0]);
        $this->assertSame('GitHub PR', $fetched->devResources[0]->name);

        $this->successResponse('{"links_created":[' . $itemJson . '],"errors":[]}');
        $created = $endpoint->createDevResources([['name' => 'PR', 'url' => 'https://github.com', 'file_key' => 'fk-1', 'node_id' => '1:2']]);
        $this->assertInstanceOf(CreateDevResourcesResponse::class, $created);
        $this->assertCount(1, $created->linksCreated);

        $this->successResponse('{"links_updated":[' . $itemJson . '],"errors":[{"id":"dr-2","error":"Not found"}]}');
        $updated = $endpoint->updateDevResources([['id' => 'dr-1', 'name' => 'Updated']]);
        $this->assertInstanceOf(UpdateDevResourcesResponse::class, $updated);
        $this->assertCount(1, $updated->linksUpdated);
        $this->assertCount(1, $updated->errors);

        $this->successResponse('');
        $deleted = $endpoint->deleteDevResource('fk-1', 'dr-1');
        $this->assertInstanceOf(DeleteDevResourceResponse::class, $deleted);
        $this->assertTrue($deleted->status);
        $this->assertSame('/v1/files/fk-1/dev_resources/dr-1', $this->mock->getLastRequest()?->getUri()->getPath());
    }

    public function testEmptySadPathsAndException(): void
    {
        $empty = DevResourcesResponse::build([]);
        $this->assertNull($empty->devResources);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new DevResourcesEndpoint($this->httpClient))->fetchDevResources('fk-1');
    }

    public function testInvalidDevResourceThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new DevResourceType(['id' => 'dr-1', 'url' => 123]);
    }
}
