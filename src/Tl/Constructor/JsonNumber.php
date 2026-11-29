<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * JSON numeric value
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/jsonNumber.html
 *
 * @param float $value Value
 */
final readonly class JsonNumber implements \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue
{
    use ConstructorTrait;

    public const TL = 'jsonNumber';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            value: (float) ($data['value'] ?? 0),
        );
    }
}
