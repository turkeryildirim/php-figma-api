<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\OEmbed\OEmbedResponse;

/**
 * https://developers.figma.com/docs/rest-api/oembed-endpoints/
 */
final class OEmbedEndpoint extends BaseEndpoint
{
    public function fetchOEmbed(
        string $url,
        ?int $maxWidth = null,
        ?int $maxHeight = null
    ): OEmbedResponse {
        $params = $this->filterParams([
            'url'       => $url,
            'maxwidth'  => $maxWidth,
            'maxheight' => $maxHeight,
        ]);
        $data   = $this->client->get('oembed', $params);
        return OEmbedResponse::build($data);
    }
}
