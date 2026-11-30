<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Traits;

use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Traits\ChildrenTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Types\File\BooleanOperationNodeType;
use Turker\FigmaAPI\Types\File\CanvasNodeType;
use Turker\FigmaAPI\Types\File\ComponentNodeType;
use Turker\FigmaAPI\Types\File\ComponentSetNodeType;
use Turker\FigmaAPI\Types\File\ConnectorNodeType;
use Turker\FigmaAPI\Types\File\DocumentNodeType;
use Turker\FigmaAPI\Types\File\EllipseNodeType;
use Turker\FigmaAPI\Types\File\FrameNodeType;
use Turker\FigmaAPI\Types\File\GroupNodeType;
use Turker\FigmaAPI\Types\File\InstanceNodeType;
use Turker\FigmaAPI\Types\File\LineNodeType;
use Turker\FigmaAPI\Types\File\RectangleNodeType;
use Turker\FigmaAPI\Types\File\RegularPolygonNodeType;
use Turker\FigmaAPI\Types\File\SectionNodeType;
use Turker\FigmaAPI\Types\File\ShapeNodeType;
use Turker\FigmaAPI\Types\File\SliceNodeType;
use Turker\FigmaAPI\Types\File\StarNodeType;
use Turker\FigmaAPI\Types\File\StickyNodeType;
use Turker\FigmaAPI\Types\File\TableCellNodeType;
use Turker\FigmaAPI\Types\File\TableNodeType;
use Turker\FigmaAPI\Types\File\TextNodeType;
use Turker\FigmaAPI\Types\File\VectorNodeType;
use Turker\FigmaAPI\Types\File\WashiTapeNodeType;
use TypeError;

final class ChildrenTraitTest extends AbstractBaseTestCase
{
    public function testResolvesAllSupportedNodeTypesAndSkipsUnknown(): void
    {
        $base = [
            'id'          => 'node-1',
            'characters'  => 'text',
            'componentId' => 'comp-1',
            'arcData'     => [
                'startingAngle' => 0,
                'endingAngle'   => 3.14,
                'innerRadius'   => 0,
            ],
        ];

        $typeMap = [
            'DOCUMENT'          => DocumentNodeType::class,
            'FRAME'             => FrameNodeType::class,
            'SECTION'           => SectionNodeType::class,
            'CANVAS'            => CanvasNodeType::class,
            'VECTOR'            => VectorNodeType::class,
            'BOOLEAN_OPERATION' => BooleanOperationNodeType::class,
            'GROUP'             => GroupNodeType::class,
            'STAR'              => StarNodeType::class,
            'LINE'              => LineNodeType::class,
            'ELLIPSE'           => EllipseNodeType::class,
            'REGULAR_POLYGON'   => RegularPolygonNodeType::class,
            'RECTANGLE'         => RectangleNodeType::class,
            'TABLE'             => TableNodeType::class,
            'TABLE_CELL'        => TableCellNodeType::class,
            'TEXT'              => TextNodeType::class,
            'SLICE'             => SliceNodeType::class,
            'COMPONENT'         => ComponentNodeType::class,
            'COMPONENT_SET'     => ComponentSetNodeType::class,
            'INSTANCE'          => InstanceNodeType::class,
            'STICKY'            => StickyNodeType::class,
            'SHAPE_WITH_TEXT'   => ShapeNodeType::class,
            'CONNECTOR'         => ConnectorNodeType::class,
            'WASHI_TAPE'        => WashiTapeNodeType::class,
        ];

        $childrenInput = [];
        foreach (array_keys($typeMap) as $type) {
            $childrenInput[] = array_merge($base, ['type' => $type]);
        }
        $childrenInput[] = ['id' => 'unknown-1', 'type' => 'FUTURE_NODE_TYPE'];

        $container = new class (['children' => $childrenInput]) extends AbstractType {
            use ChildrenTrait;

            public function __construct(array $data)
            {
                $this->runTraitMethods($data);
            }
        };

        $this->assertIsArray($container->children);
        $this->assertCount(count($typeMap), $container->children);

        $expectedClasses = array_values($typeMap);
        foreach ($expectedClasses as $index => $expectedClass) {
            $this->assertInstanceOf($expectedClass, $container->children[$index]);
        }
    }

    public function testOnlyUnknownChildrenYieldsNull(): void
    {
        $container = new class ([
            'children' => [
                ['id' => '1', 'type' => 'UNSUPPORTED'],
            ],
        ]) extends AbstractType {
            use ChildrenTrait;

            public function __construct(array $data)
            {
                $this->runTraitMethods($data);
            }
        };

        $this->assertNull($container->children);
    }

    public function testNonArrayChildThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new class (['children' => ['invalid-child']]) extends AbstractType {
            use ChildrenTrait;

            public function __construct(array $data)
            {
                $this->runTraitMethods($data);
            }
        };
    }
}
