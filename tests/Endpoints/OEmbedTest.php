<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\OEmbedEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\OEmbed\OEmbedResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use TypeError;

final class OEmbedTest extends AbstractBaseTestCase
{
    public function testFetchOEmbedHappyPath(): void
    {
        $json = '{"version":"1.0","type":"rich","title":"Design File","key":"fk","url":"https://www.figma.com/file/fk","provider_name":"Figma","provider_url":"https://www.figma.com","cache_age":3600,"width":800,"height":450,"html":"<iframe></iframe>","is_published_site":false,"folder_name":"Main","thumbnail_url":"https://img","thumbnail_width":400,"thumbnail_height":300}';
        $this->successResponse($json);

        $endpoint = new OEmbedEndpoint($this->httpClient);
        $res      = $endpoint->fetchOEmbed('https://www.figma.com/file/fk', 800, 450);

        $this->assertInstanceOf(OEmbedResponse::class, $res);
        $this->assertSame('/v1/oembed', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame(
            'url=' . urlencode('https://www.figma.com/file/fk') . '&maxwidth=800&maxheight=450',
            $this->mock->getLastRequest()?->getUri()->getQuery()
        );
        $this->assertSame('1.0', $res->version);
        $this->assertSame('rich', $res->type);
        $this->assertSame('Design File', $res->title);
        $this->assertSame(800, $res->width);
        $this->assertSame(450, $res->height);
        $this->assertFalse($res->isPublishedSite);
    }

    public function testSadPathsEmptyAndException(): void
    {
        $empty = OEmbedResponse::build([]);
        $this->assertNull($empty->version);
        $this->assertNull($empty->isPublishedSite);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new OEmbedEndpoint($this->httpClient))->fetchOEmbed('https://www.figma.com/file/missing');
    }

    public function testInvalidTitleThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        OEmbedResponse::build(['title' => 123]);
    }
}
