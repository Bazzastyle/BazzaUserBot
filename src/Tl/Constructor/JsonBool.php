<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * JSON boolean value
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/jsonBool.html
 *
 * @param bool $value Value
 */
final readonly class JsonBool implements \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue
{
    use ConstructorTrait;

    public const TL = 'jsonBool';
    public const FLAG_TRUE = [];

    public function __construct(
        public bool $value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            value: (bool) ($data['value'] ?? false),
        );
    }
}
