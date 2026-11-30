<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Responses\OEmbed;

use Turker\FigmaAPI\Responses\BaseResponse;
use Turker\FigmaAPI\Util\Helper;

final class OEmbedResponse extends BaseResponse
{
    public readonly ?string $version;
    public readonly ?string $type;
    public readonly ?string $title;
    public readonly ?string $key;
    public readonly ?string $url;
    public readonly ?string $providerName;
    public readonly ?string $providerUrl;
    public readonly int|float|null $cacheAge;
    public readonly int|float|null $width;
    public readonly int|float|null $height;
    public readonly ?string $html;
    public readonly ?bool $isPublishedSite;
    public readonly ?string $folderName;
    public readonly ?string $thumbnailUrl;
    public readonly int|float|null $thumbnailWidth;
    public readonly int|float|null $thumbnailHeight;

    public function __construct(array $data)
    {
        $this->version         = Helper::asNullableString($data['version'] ?? null);
        $this->type            = Helper::asNullableString($data['type'] ?? null);
        $this->title           = Helper::asNullableString($data['title'] ?? null);
        $this->key             = Helper::asNullableString($data['key'] ?? null);
        $this->url             = Helper::asNullableString($data['url'] ?? null);
        $this->providerName    = Helper::asNullableString($data['provider_name'] ?? null);
        $this->providerUrl     = Helper::asNullableString($data['provider_url'] ?? null);
        $this->cacheAge        = Helper::makeInteger($data['cache_age'] ?? null);
        $this->width           = Helper::makeInteger($data['width'] ?? null);
        $this->height          = Helper::makeInteger($data['height'] ?? null);
        $this->html            = Helper::asNullableString($data['html'] ?? null);
        $this->isPublishedSite = Helper::makeBoolean($data['is_published_site'] ?? null);
        $this->folderName      = Helper::asNullableString($data['folder_name'] ?? null);
        $this->thumbnailUrl    = Helper::asNullableString($data['thumbnail_url'] ?? null);
        $this->thumbnailWidth  = Helper::makeInteger($data['thumbnail_width'] ?? null);
        $this->thumbnailHeight = Helper::makeInteger($data['thumbnail_height'] ?? null);
    }
}
