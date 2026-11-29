<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A photo with stickers attached
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickeredMediaPhoto.html
 *
 * @param Type\InputPhoto $id The photo
 */
final readonly class InputStickeredMediaPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickeredMedia
{
    use ConstructorTrait;

    public const TL = 'inputStickeredMediaPhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::object($data['id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class),
        );
    }
}
