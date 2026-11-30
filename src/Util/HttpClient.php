<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Util;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;
use Stringable;
use Turker\FigmaAPI\Exception\FigmaAPIException;

final class HttpClient
{
    private string $apiKey  = '';
    private string $baseUrl = 'https://api.figma.com/v1/';
    /**
     * @var array<string, non-empty-array<string>|string>
     */
    private array $header = [];
    private ?LoggerInterface $logger;
    private ?CacheInterface $cache;
    private ?Client $client = null;
    /**
     * @var array<string, list<string>>
     */
    private array $endpointCacheKeys = [];

    /**
     * @var array{base_uri: string, headers: array<string, non-empty-array<string>|string>, http_errors: bool, verify: bool, handler?: callable(RequestInterface, array<mixed>): PromiseInterface<ResponseInterface, mixed>}
     */
    private array $defaults = [
        'base_uri' => 'https://api.figma.com/v1/',
        'headers' => [
            'Content-Type' => 'application/json',
            'User-Agent' => 'PHP Library for Figma Rest API'
        ],
        'http_errors' => false,
        'verify' => true,
    ];

    public function __construct(
        ?LoggerInterface $logger = null,
        ?CacheInterface $cache = null,
    ) {
        $this->logger = $logger;
        $this->cache  = $cache;
    }

    public function setApiKey(string $apiKey): HttpClient
    {
        $this->addHeader(['X-Figma-Token' => $apiKey]);
        $this->apiKey = $apiKey;
        $this->client = null;
        return $this;
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function setBaseUrl(string $baseUrl): HttpClient
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->client  = null;
        return $this;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function setVerifySsl(bool $verify): HttpClient
    {
        $this->defaults['verify'] = $verify;
        $this->client             = null;
        return $this;
    }

    public function getVerifySsl(): bool
    {
        return $this->defaults['verify'];
    }

    /**
     * @return array<string, non-empty-array<string>|string>
     */
    public function getHeader(): array
    {
        return $this->header;
    }

    /**
     * @param array<string, non-empty-array<string>|string> $header
     */
    public function setHeader(array $header): HttpClient
    {
        $this->header = $header;
        $this->client = null;
        return $this;
    }

    /**
     * @param array<string, non-empty-array<string>|string> $header
     */
    public function addHeader(array $header): HttpClient
    {
        $this->header = array_merge($this->header, $header);
        $this->client = null;
        return $this;
    }

    /**
     * @return array<mixed>
     */
    public function post(string $endpoint, mixed $body): array
    {
        $this->log('info', 'POST request', [$endpoint]);
        $this->removeFromCache($endpoint);
        return $this->request('post', $endpoint, [], $body);
    }

    /**
     * @return array<mixed>
     */
    public function put(string $endpoint, mixed $body): array
    {
        $this->log('info', 'PUT request', [$endpoint]);
        $this->removeFromCache($endpoint);
        return $this->request('put', $endpoint, [], $body);
    }

    /**
     * @return array<mixed>
     */
    public function delete(string $endpoint, array $queryParams = []): array
    {
        $url = $this->buildUrl($endpoint, $queryParams);
        $this->log('info', 'DELETE request', [$url]);
        $this->removeFromCache($endpoint);
        return $this->request('delete', $endpoint, $queryParams);
    }

    /**
     * @return array<mixed>
     */
    public function get(string $endpoint, array $queryParams = []): array
    {
        $url = $this->buildUrl($endpoint, $queryParams);
        $this->log('info', 'GET request', [$url]);
        $key   = md5($url);
        $cache = $this->fetchFromCache($key);
        if (is_array($cache)) {
            $this->log('info', 'GET request data returned from cache', [$key]);
            return $cache;
        }

        $data = $this->request('get', $endpoint, $queryParams);
        $this->storeToCache($key, $data);
        $normalized = ltrim($endpoint, '/');
        $this->endpointCacheKeys[$normalized][] = $key;
        $this->log('info', 'GET request data set to cache', [$key]);

        return $data;
    }

    /**
     * @return array<mixed>
     */
    private function request(string $method, string $endpoint, array $queryParams = [], mixed $body = null): array
    {
        try {
            if ($this->getBaseUrl() === '') {
                throw new Exception('Base URL must be set');
            }

            if ($this->getApiKey() === '') {
                throw new Exception('API key must be set');
            }

            $method = strtolower($method);

            if (in_array($method, ['post', 'put'], true) && ($body === null || $body === '' || $body === [])) {
                throw new Exception('Body required for POST and PUT requests');
            }

            $encodedBody = in_array($method, ['post', 'put'], true) ? Helper::jsonEncode($body) : null;

            $client = $this->getHttpClient();

            $uri = $this->buildUrl($endpoint, $queryParams);

            $request = new Request($method, $uri, $this->getHeader(), $encodedBody);

            $response = $client->send($request);

            if ($response->getStatusCode() >= 299) {
                $decoded         = Helper::jsonDecode($response->getBody()->getContents());
                $err             = $decoded['err'] ?? $decoded['message'] ?? $decoded['error'] ?? null;
                $returnedMessage = is_string($err) && $err !== '' ? 'Response message: ' . $err : '';

                $this->log(
                    'error',
                    'Request failed with HTTP code ' . $response->getStatusCode() . '. ' . $returnedMessage,
                    [$uri]
                );

                throw new FigmaAPIException(
                    'Request failed with HTTP code ' . $response->getStatusCode() . '. ' . $returnedMessage,
                    $response->getStatusCode()
                );
            }

            $content = $response->getBody()->getContents();
            return $this->setEmptyStringToNull(Helper::jsonDecode($content));
        } catch (FigmaAPIException $exception) {
            $this->log('error', $exception->getMessage(), [$exception]);
            throw $exception;
        } catch (ClientExceptionInterface | Exception $exception) {
            $this->log('error', $exception->getMessage(), [$exception]);
            throw new FigmaAPIException(
                $exception->getMessage(),
                (int) $exception->getCode(),
                $exception instanceof Exception ? $exception : null
            );
        }
    }

    private function getHttpClient(): Client
    {
        if ($this->client === null) {
            $this->client = new Client($this->prepareConfig());
        }

        return $this->client;
    }

    private function log(mixed $level, string|Stringable $message, array $context = []): void
    {
        if (null === $this->logger) {
            return;
        }

        $this->logger->log($level, 'Figma API: ' . $message, $context);
    }

    private function storeToCache(string $key, mixed $data, int $ttl = 300): void
    {
        if (null === $this->cache) {
            return;
        }

        if ($this->cache->get($key) === $data) {
            return;
        }

        $this->cache->set($key, $data, $ttl);
    }

    private function fetchFromCache(string $key): mixed
    {
        return $this->cache?->get($key);
    }

    private function removeFromCache(string $endpoint): void
    {
        if (null === $this->cache) {
            return;
        }

        $normalized = ltrim($endpoint, '/');
        $keys       = $this->endpointCacheKeys[$normalized] ?? [];
        $keys[]     = md5($this->buildUrl($endpoint));

        foreach (array_unique($keys) as $key) {
            $this->cache->delete($key);
        }
        unset($this->endpointCacheKeys[$normalized]);
    }

    /**
     * @param array<mixed> $content
     * @return array<mixed>
     */
    private function setEmptyStringToNull(array $content): array
    {
        foreach ($content as $key => $value) {
            if (is_array($value)) {
                $content[$key] = $this->setEmptyStringToNull($value);
            }
            if ($value === '') {
                $content[$key] = null;
            }
        }

        return $content;
    }

    /**
     * @return array{base_uri: string, headers: array<string, non-empty-array<string>|string>, http_errors: bool, verify: bool, handler?: callable(RequestInterface, array<mixed>): PromiseInterface<ResponseInterface, mixed>}
     */
    private function prepareConfig(): array
    {
        $config            = $this->defaults;
        $config['headers'] = array_merge($config['headers'], $this->getHeader());
        return $config;
    }

    private function buildUrl(string $endpoint, array $queryParams = []): string
    {
        $base = rtrim($this->getBaseUrl(), '/');
        $path = ltrim($endpoint, '/');
        if (preg_match('#^v\d+/#', $path) === 1 && preg_match('#/v\d+$#', $base) === 1) {
            $base = substr($base, 0, (int) strrpos($base, '/'));
        }
        $url = $path === '' ? $base . '/' : $base . '/' . $path;
        if ($queryParams !== []) {
            $url .= Helper::toHttpQuery($queryParams);
        }
        return $url;
    }

    final public function __injectTestHandler(MockHandler $mock): void
    {
        $handlerStack              = HandlerStack::create($mock);
        $this->defaults['handler'] = $handlerStack;
        $this->client              = null;
    }
}
