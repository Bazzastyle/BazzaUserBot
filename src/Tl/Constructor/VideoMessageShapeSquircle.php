<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageShapeSquircle attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageShapeSquircle.html
 */
final readonly class VideoMessageShapeSquircle implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageShape
{
    use ConstructorTrait;

    public const TL = 'videoMessageShapeSquircle';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
