<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Util\HttpClient;

class BaseEndpoint
{
    protected HttpClient $client;

    public function __construct(HttpClient $client)
    {
        $this->client = $client;
    }

    /**
     * @param array<string, int|float|string|bool|null> $params
     * @return array<string, int|float|string|bool>
     */
    protected function filterParams(array $params): array
    {
        return array_filter(
            $params,
            static fn (int|float|string|bool|null $value): bool => $value !== null
        );
    }
}
