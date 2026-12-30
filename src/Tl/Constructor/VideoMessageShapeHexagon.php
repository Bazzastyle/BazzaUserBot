<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageShapeHexagon attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageShapeHexagon.html
 */
final readonly class VideoMessageShapeHexagon implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageShape
{
    use ConstructorTrait;

    public const TL = 'videoMessageShapeHexagon';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
