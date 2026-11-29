<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * JSON object value
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/jsonObject.html
 *
 * @param list<Type\JSONObjectValue> $value Values
 */
final readonly class JsonObject implements \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue
{
    use ConstructorTrait;

    public const TL = 'jsonObject';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            value: Hydrator::list($data['value'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\JSONObjectValue::class),
        );
    }
}
