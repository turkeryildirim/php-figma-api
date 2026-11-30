<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests;

use Monolog\Handler\TestHandler;
use Monolog\Logger as MonologLogger;
use Turker\FigmaAPI\FigmaClient;
use Turker\FigmaAPI\Util\ArrayCache;
use Turker\FigmaAPI\Util\HttpClient;

final class FigmaClientTest extends AbstractBaseTestCase
{
    public function testFactoryAndGetWithApiKeyUsesDefaultDrivers(): void
    {
        $factory = FigmaClient::factory();
        $client  = $factory->getWithApiKey('my-token');

        $this->assertInstanceOf(FigmaClient::class, $factory);
        $this->assertInstanceOf(HttpClient::class, $client);
        $this->assertSame('my-token', $client->getApiKey());
        $this->assertTrue($client->getVerifySsl());
    }

    public function testDriverSettersAndConstructor(): void
    {
        $cache   = new ArrayCache();
        $logger  = new MonologLogger('test', [new TestHandler()]);
        $factory = (new FigmaClient())
            ->setCacheDriver($cache)
            ->setLogDriver($logger);

        $client = $factory->getWithApiKey('token-2');

        $this->assertInstanceOf(HttpClient::class, $client);
        $this->assertSame('token-2', $client->getApiKey());

        $explicit = FigmaClient::factory($cache, $logger)->getWithApiKey('token-3');
        $this->assertSame('token-3', $explicit->getApiKey());
    }
}
