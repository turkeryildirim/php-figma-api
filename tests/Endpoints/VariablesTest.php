<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\VariablesEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\Variables\PostVariablesResponse;
use Turker\FigmaAPI\Responses\Variables\VariablesResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\Variable\VariableCollectionType;
use Turker\FigmaAPI\Types\Variable\VariableType;
use TypeError;

final class VariablesTest extends AbstractBaseTestCase
{
    public function testFetchLocalPublishedAndModifyVariablesHappyPaths(): void
    {
        $payload  = '{"status":200,"error":false,"meta":{"variables":{"v1":{"id":"v1","name":"primary","key":"k1","variableCollectionId":"vc1","resolvedType":"COLOR","valuesByMode":{"m1":{"r":1,"g":0,"b":0,"a":1}},"remote":false,"hiddenFromPublishing":false,"scopes":["ALL_SCOPES"],"codeSyntax":{"WEB":"var(--primary)"},"deletedButReferenced":false}},"variableCollections":{"vc1":{"id":"vc1","name":"Colors","key":"ck1","modes":[{"modeId":"m1","name":"Light"}],"defaultModeId":"m1","remote":false,"hiddenFromPublishing":false,"variableIds":["v1"]}}}}';
        $endpoint = new VariablesEndpoint($this->httpClient);

        $this->successResponse($payload);
        $local = $endpoint->fetchLocalVariables('fileKey');

        $this->assertInstanceOf(VariablesResponse::class, $local);
        $this->assertSame('/v1/files/fileKey/variables/local', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertInstanceOf(VariableType::class, $local->variables['v1']);
        $this->assertInstanceOf(VariableCollectionType::class, $local->variableCollections['vc1']);
        $this->assertSame('COLOR', $local->variables['v1']->resolvedType);
        $this->assertSame('m1', $local->variableCollections['vc1']->defaultModeId);

        $publishedPayload = '{"status":200,"error":false,"meta":{"variables":{"v1":{"id":"v1","subscribed_id":"sub1","name":"primary","key":"k1","variableCollectionId":"vc1","resolvedDataType":"COLOR","updatedAt":"2026-01-01"}},"variableCollections":{"vc1":{"id":"vc1","subscribed_id":"subvc1","name":"Colors","key":"ck1","updatedAt":"2026-01-01"}}}}';
        $this->successResponse($publishedPayload);
        $published = $endpoint->fetchPublishedVariables('fileKey');
        $this->assertSame('/v1/files/fileKey/variables/published', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('sub1', $published->variables['v1']->subscribedId);
        $this->assertSame('subvc1', $published->variableCollections['vc1']->subscribedId);

        $this->successResponse('{"status":200,"error":false,"meta":{"tempIdToRealId":{"temp_1":"VariableID:1:2"}}}');
        $post = $endpoint->modifyVariables('fileKey', ['variables' => [['action' => 'CREATE', 'id' => 'temp_1']]]);
        $this->assertInstanceOf(PostVariablesResponse::class, $post);
        $this->assertSame('VariableID:1:2', $post->tempIdToRealId['temp_1']);
    }

    public function testEmptyAndInvalidVariableSadPaths(): void
    {
        $empty = VariablesResponse::build([]);
        $this->assertNull($empty->variables);
        $this->assertNull($empty->variableCollections);

        $postEmpty = PostVariablesResponse::build([]);
        $this->assertNull($postEmpty->tempIdToRealId);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new VariablesEndpoint($this->httpClient))->fetchLocalVariables('fileKey');
    }

    public function testInvalidVariableScopeThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new VariableType(['id' => 'v1', 'scopes' => [123]]);
    }
}
