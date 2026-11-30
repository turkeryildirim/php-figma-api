<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Util;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Util\ArrayCache;
use Turker\FigmaAPI\Util\HttpClient;

final class HttpClientTest extends AbstractBaseTestCase
{
    public function testBaseUrlException(): void
    {
        $this->httpClient->setBaseUrl('');
        $this->expectException(FigmaAPIException::class);
        $this->expectExceptionMessage('Base URL must be set');
        $this->httpClient->get('test');
    }

    public function testApiKeyException(): void
    {
        $this->httpClient->setApiKey('');
        $this->expectException(FigmaAPIException::class);
        $this->expectExceptionMessage('API key must be set');
        $this->httpClient->get('test');
    }

    public function testEmptyBodyException(): void
    {
        $this->expectException(FigmaAPIException::class);
        $this->expectExceptionMessage('Body required for POST and PUT requests');
        $this->httpClient->post('test', []);
    }

    public function testServerException(): void
    {
        $this->mock->reset();
        $this->mock->append(new Response(500));

        $this->expectException(FigmaAPIException::class);
        $this->expectExceptionMessage('An internal server error occurred. Please try again later.');
        $this->httpClient->get('test');
    }

    public function testPutRequest(): void
    {
        $this->successResponse('{"success":true}');
        $response = $this->httpClient->put('/', '{"data":"test"}');
        $this->assertTrue($response['success']);
    }

    public function testPostRequest(): void
    {
        $this->successResponse('{"success":true}');
        $response = $this->httpClient->post('/', '{"data":"test"}');
        $this->assertTrue($response['success']);
    }

    public function testDeleteRequest(): void
    {
        $this->successResponse('{"success":true}');
        $response = $this->httpClient->delete('/');
        $this->assertTrue($response['success']);
    }

    public function testGetRequest(): void
    {
        $this->successResponse('{"success":true}');
        $response = $this->httpClient->get('/');
        $this->assertTrue($response['success']);
    }

    public function testGetRequestWithJsonResponse(): void
    {
        $this->successResponse('{"success":true}');
        $response = $this->httpClient->get('/');
        $this->assertTrue($response['success']);
    }

    public function testSetApiKey(): void
    {
        $this->httpClient->setApiKey('key');
        $this->assertEquals('key', $this->httpClient->getApiKey());
    }

    public function testSetBaseUrl(): void
    {
        $this->httpClient->setBaseUrl('url/');
        $this->assertEquals('url', $this->httpClient->getBaseUrl());
    }

    public function testSetHeader(): void
    {
        $this->httpClient->setHeader(['a' => 'b']);
        $this->assertEquals(['a' => 'b'], $this->httpClient->getHeader());
    }

    public function testAddHeader(): void
    {
        $this->httpClient->setHeader(['a' => 'b']);
        $this->httpClient->addHeader(['d' => 'f']);
        $this->assertEquals(['a' => 'b', 'd' => 'f'], $this->httpClient->getHeader());
    }

    public function testReturnSelfMethods(): void
    {
        $obj = $this->httpClient->setApiKey('key');
        $this->assertSame($this->httpClient, $obj);

        $obj = $this->httpClient->setBaseUrl('key');
        $this->assertSame($this->httpClient, $obj);

        $obj = $this->httpClient->setHeader([]);
        $this->assertSame($this->httpClient, $obj);

        $obj = $this->httpClient->addHeader([]);
        $this->assertSame($this->httpClient, $obj);

        $obj = $this->httpClient->setVerifySsl(true);
        $this->assertSame($this->httpClient, $obj);
    }

    public function testVerifySslToggleAndBaseUrlWithoutTrailingSlash(): void
    {
        $this->assertTrue($this->httpClient->getVerifySsl());
        $this->httpClient->setVerifySsl(false);
        $this->assertFalse($this->httpClient->getVerifySsl());

        $this->httpClient->setBaseUrl('https://example.com/v1');
        $this->successResponse('{"ok":true}');
        $response = $this->httpClient->get('files/abc');

        $this->assertTrue($response['ok']);
        $this->assertSame('https://example.com/v1/files/abc', (string) $this->mock->getLastRequest()?->getUri());
    }

    public function testGetCacheHitAndPostInvalidatesTrackedEndpointCache(): void
    {
        $mock = new MockHandler([
            new Response(200, [], '{"step":"first"}'),
            new Response(200, [], '{"posted":true}'),
            new Response(200, [], '{"step":"refreshed"}'),
        ]);

        $client = new HttpClient(null, new ArrayCache());
        $client->setApiKey('cache-key');
        $client->__injectTestHandler($mock);

        $first  = $client->get('files/key/comments', ['as_md' => 'true']);
        $cached = $client->get('files/key/comments', ['as_md' => 'true']);

        $this->assertSame('first', $first['step']);
        $this->assertSame('first', $cached['step']);
        $this->assertSame(2, $mock->count());

        $client->post('files/key/comments', ['message' => 'hi']);
        $refreshed = $client->get('files/key/comments', ['as_md' => 'true']);

        $this->assertSame('refreshed', $refreshed['step']);
        $this->assertSame(0, $mock->count());
    }

    public function testErrorResponsePreservesStatusCodeAndFallbackKeys(): void
    {
        $this->mock->reset();
        $this->mock->append(new Response(502, [], '{"message":"Bad gateway"}'));

        try {
            $this->httpClient->get('files/abc');
            $this->fail('Expected FigmaAPIException to be thrown.');
        } catch (FigmaAPIException $exception) {
            $this->assertSame(502, $exception->getCode());
            $this->assertStringContainsString('Bad gateway', $exception->getMessage());
        }
    }

    public function testClientWithoutLoggerAndCacheHandlesGetAndPost(): void
    {
        $bareClient = new HttpClient();
        $mock       = new MockHandler([
            new Response(200, [], '{"empty":""}'),
            new Response(200, [], '{"created":true}'),
        ]);
        $bareClient->__injectTestHandler($mock);
        $bareClient->setApiKey('bare-key');

        $getResult  = $bareClient->get('me');
        $postResult = $bareClient->post('files/key/comments', ['message' => 'test']);

        $this->assertNull($getResult['empty']);
        $this->assertTrue($postResult['created']);
    }

    public function testVersionedEndpointPathsResolveAtApiRoot(): void
    {
        $this->successResponse('{"webhooks":[]}');
        $this->httpClient->get('v2/webhooks');
        $this->assertSame('/v2/webhooks', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('https://api.figma.com/v2/webhooks', (string) $this->mock->getLastRequest()?->getUri());
    }
}
