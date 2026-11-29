<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputPageBlockMap attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPageBlockMap.html
 *
 * @param Type\InputGeoPoint $geo
 * @param int $zoom
 * @param int $w
 * @param int $h
 * @param Type\PageCaption $caption
 */
final readonly class InputPageBlockMap implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'inputPageBlockMap';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint $geo,
        public int $zoom,
        public int $w,
        public int $h,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            geo: Hydrator::object($data['geo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint::class),
            zoom: (int) ($data['zoom'] ?? 0),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
        );
    }
}
