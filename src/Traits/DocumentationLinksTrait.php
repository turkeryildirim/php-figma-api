<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Traits;

use Turker\FigmaAPI\Util\Helper;

trait DocumentationLinksTrait
{
    /**
     * @var string[]|null
     */
    public readonly ?array $documentationLinks;
    final protected function __documentationLinks(array $data): void
    {
        $documentationLinks = null;
        $rawLinks           = $data['documentationLinks'] ?? null;
        if (is_array($rawLinks) && $rawLinks !== []) {
            $documentationLinks = [];
            foreach ($rawLinks as $link) {
                $linkArray            = Helper::asArray($link);
                $documentationLinks[] = Helper::asString($linkArray['url'] ?? null);
            }
        }
        $this->documentationLinks = $documentationLinks;
    }
}
