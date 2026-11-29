<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * JSON key: value pair
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/jsonObjectValue.html
 *
 * @param string $key Key
 * @param Type\JSONValue $value Value
 */
final readonly class JsonObjectValue implements \Bazzastyle\BazzaUserBot\Tl\Type\JSONObjectValue
{
    use ConstructorTrait;

    public const TL = 'jsonObjectValue';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $key,
        public \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue $value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            key: (string) ($data['key'] ?? ''),
            value: Hydrator::object($data['value'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue::class),
        );
    }
}
