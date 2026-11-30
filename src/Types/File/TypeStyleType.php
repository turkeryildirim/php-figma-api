<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Types\File;

use Turker\FigmaAPI\Enums\File\HyperlinkTypeEnum;
use Turker\FigmaAPI\Enums\File\LineHeightUnitEnum;
use Turker\FigmaAPI\Enums\File\SemanticItalicEnum;
use Turker\FigmaAPI\Enums\File\SemanticWeightEnum;
use Turker\FigmaAPI\Enums\File\TextAlignHorizontalEnum;
use Turker\FigmaAPI\Enums\File\TextAlignVerticalEnum;
use Turker\FigmaAPI\Enums\File\TextAutoResizeEnum;
use Turker\FigmaAPI\Enums\File\TextCaseEnum;
use Turker\FigmaAPI\Enums\File\TextDecorationEnum;
use Turker\FigmaAPI\Enums\File\TextTruncationEnum;
use Turker\FigmaAPI\Traits\BoundVariablesTrait;
use Turker\FigmaAPI\Traits\FillsTrait;
use Turker\FigmaAPI\Types\AbstractType;
use Turker\FigmaAPI\Util\Helper;

class TypeStyleType extends AbstractType
{
    use BoundVariablesTrait;
    use FillsTrait;

    public readonly ?string $fontFamily;
    public readonly ?string $fontPostScriptName;
    public readonly ?string $fontStyle;
    public readonly int|float|null $paragraphSpacing;
    public readonly int|float|null $paragraphIndent;
    public readonly int|float|null $listSpacing;
    public readonly ?bool $italic;
    public readonly int|float|null $fontWeight;
    public readonly int|float|null $fontSize;
    public readonly ?string $textCase;
    public readonly ?string $textDecoration;
    public readonly ?string $textAutoResize;
    public readonly ?string $textTruncation;
    public readonly int|float|null $maxLines;
    public readonly ?string $textAlignHorizontal;
    public readonly ?string $textAlignVertical;
    public readonly int|float|null $letterSpacing;
    public readonly ?string $hyperlink;
    /**
     * @var array<int|string>|null
     */
    public readonly ?array $opentypeFlags;
    public readonly int|float|null $lineHeightPx;
    public readonly int|float|null $lineHeightPercent;
    public readonly int|float|null $lineHeightPercentFontSize;
    public readonly ?string $lineHeightUnit;
    public readonly ?bool $isOverrideOverTextStyle;
    public readonly ?string $semanticWeight;
    public readonly ?string $semanticItalic;


    public function __construct(array $data)
    {
        $this->runTraitMethods($data);
        $this->fontFamily                = Helper::asNullableString($data['fontFamily'] ?? null);
        $this->fontWeight                = Helper::makeInteger($data['fontWeight'] ?? null);
        $this->fontSize                  = Helper::makeInteger($data['fontSize'] ?? null);
        $this->lineHeightPx              = Helper::makeInteger($data['lineHeightPx'] ?? null);
        $this->fontPostScriptName        = Helper::asNullableString($data['fontPostScriptName'] ?? null);
        $this->fontStyle                 = Helper::asNullableString($data['fontStyle'] ?? null);
        $this->paragraphSpacing          = Helper::makeInteger($data['paragraphSpacing'] ?? null, 0);
        $this->paragraphIndent           = Helper::makeInteger($data['paragraphIndent'] ?? null, 0);
        $this->listSpacing               = Helper::makeInteger($data['listSpacing'] ?? null, 0);
        $this->italic                    = Helper::makeBoolean($data['italic'] ?? null, false);
        $this->maxLines                  = Helper::makeInteger($data['maxLines'] ?? null);
        $this->letterSpacing             = Helper::makeInteger($data['letterSpacing'] ?? null);
        $this->lineHeightPercent         = Helper::makeInteger($data['lineHeightPercent'] ?? null, 100);
        $this->lineHeightPercentFontSize = Helper::makeInteger($data['lineHeightPercentFontSize'] ?? null);
        $this->isOverrideOverTextStyle   = Helper::makeBoolean($data['isOverrideOverTextStyle'] ?? null, false);


        $this->textCase = Helper::makeFromEnum(
            Helper::asNullableString($data['textCase'] ?? null),
            TextCaseEnum::class,
            TextCaseEnum::ORIGINAL->value,
        );

        $this->textDecoration = Helper::makeFromEnum(
            Helper::asNullableString($data['textDecoration'] ?? null),
            TextDecorationEnum::class,
            TextDecorationEnum::NONE->value
        );

        $this->textAutoResize = Helper::makeFromEnum(
            Helper::asNullableString($data['textAutoResize'] ?? null),
            TextAutoResizeEnum::class,
            TextAutoResizeEnum::NONE->value
        );

        $this->textTruncation = Helper::makeFromEnum(
            Helper::asNullableString($data['textTruncation'] ?? null),
            TextTruncationEnum::class,
            TextTruncationEnum::DISABLED->value
        );

        $this->textAlignHorizontal = Helper::makeFromEnum(
            Helper::asNullableString($data['textAlignHorizontal'] ?? null),
            TextAlignHorizontalEnum::class
        );

        $this->textAlignVertical = Helper::makeFromEnum(
            Helper::asNullableString($data['textAlignVertical'] ?? null),
            TextAlignVerticalEnum::class
        );

        $this->hyperlink = Helper::makeFromEnum(
            Helper::asNullableString($data['hyperlink'] ?? null),
            HyperlinkTypeEnum::class
        );

        $this->lineHeightUnit = Helper::makeFromEnum(
            Helper::asNullableString($data['lineHeightUnit'] ?? null),
            LineHeightUnitEnum::class
        );

        $this->semanticWeight = Helper::makeFromEnum(
            Helper::asNullableString($data['semanticWeight'] ?? null),
            SemanticWeightEnum::class
        );

        $this->semanticItalic = Helper::makeFromEnum(
            Helper::asNullableString($data['semanticItalic'] ?? null),
            SemanticItalicEnum::class
        );

        $opentypeFlags = null;
        $rawFlags      = $data['opentypeFlags'] ?? null;
        if (is_array($rawFlags) && $rawFlags !== []) {
            $opentypeFlags = [];
            foreach ($rawFlags as $k => $v) {
                if (is_int($v) || is_string($v)) {
                    $opentypeFlags[$k] = $v;
                }
            }
        }
        $this->opentypeFlags = $opentypeFlags;
    }
}
