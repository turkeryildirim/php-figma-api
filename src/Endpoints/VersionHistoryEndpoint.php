<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\VersionHistory\VersionHistoryResponse;

/**
 * https://www.figma.com/developers/api#version-history
 */
final class VersionHistoryEndpoint extends BaseEndpoint
{
    public function fetchAll(
        string $fileKey,
        ?int $pageSize = null,
        ?string $before = null,
        ?string $after = null
    ): VersionHistoryResponse {
        $params = $this->filterParams([
            'page_size' => $pageSize,
            'before' => $before,
            'after' => $after,
        ]);
        $data   = $this->client->get('files/' . $fileKey . '/versions', $params);
        return VersionHistoryResponse::build($data);
    }
}
