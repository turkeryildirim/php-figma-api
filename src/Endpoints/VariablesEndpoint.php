<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\Variables\PostVariablesResponse;
use Turker\FigmaAPI\Responses\Variables\VariablesResponse;

/**
 * https://developers.figma.com/docs/rest-api/variables-endpoints/
 */
final class VariablesEndpoint extends BaseEndpoint
{
    public function fetchLocalVariables(string $fileKey): VariablesResponse
    {
        $data = $this->client->get('files/' . $fileKey . '/variables/local');
        return VariablesResponse::build($data);
    }

    public function fetchPublishedVariables(string $fileKey): VariablesResponse
    {
        $data = $this->client->get('files/' . $fileKey . '/variables/published');
        return VariablesResponse::build($data);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function modifyVariables(string $fileKey, array $payload): PostVariablesResponse
    {
        $data = $this->client->post('files/' . $fileKey . '/variables', $payload);
        return PostVariablesResponse::build($data);
    }
}
