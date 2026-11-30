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
    protected function filterParams(array $params, bool $stringifyBooleans = true): array
    {
        $filtered = array_filter(
            $params,
            static fn (int|float|string|bool|null $value): bool => $value !== null
        );
        if (!$stringifyBooleans) {
            return $filtered;
        }

        return array_map(
            static fn (int|float|string|bool $value): int|float|string => is_bool($value)
                ? ($value ? 'true' : 'false')
                : $value,
            $filtered
        );
    }

    /**
     * @param string|array<string>|null $values
     */
    protected function joinList(string|array|null $values): ?string
    {
        if (is_array($values)) {
            return implode(',', $values);
        }

        return $values;
    }
}
