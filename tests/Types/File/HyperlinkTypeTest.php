<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Types\File;

use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\File\HyperlinkType;
use TypeError;

final class HyperlinkTypeTest extends AbstractBaseTestCase
{
    public function testWithUrlData(): void
    {
        $hyperlink = new HyperlinkType([
            'type' => 'URL',
            'url'  => 'https://www.figma.com',
        ]);

        $this->assertSame('URL', $hyperlink->type);
        $this->assertSame('https://www.figma.com', $hyperlink->url);
        $this->assertNull($hyperlink->nodeID);
    }

    public function testWithNodeIdVariants(): void
    {
        $upper = new HyperlinkType([
            'type'   => 'NODE',
            'nodeID' => '10:20',
        ]);
        $camel = new HyperlinkType([
            'type'   => 'NODE',
            'nodeId' => '30:40',
        ]);

        $this->assertSame('NODE', $upper->type);
        $this->assertSame('10:20', $upper->nodeID);
        $this->assertNull($upper->url);

        $this->assertSame('NODE', $camel->type);
        $this->assertSame('30:40', $camel->nodeID);
    }

    public function testWithEmptyAndInvalidEnumReturnsNull(): void
    {
        $empty   = new HyperlinkType([]);
        $invalid = new HyperlinkType(['type' => 'UNKNOWN']);

        $this->assertNull($empty->type);
        $this->assertNull($empty->url);
        $this->assertNull($empty->nodeID);
        $this->assertNull($invalid->type);
    }

    public function testWithNonStringUrlThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new HyperlinkType(['url' => 123]);
    }

    public function testWithNonStringNodeIdThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new HyperlinkType(['nodeID' => 456]);
    }
}
