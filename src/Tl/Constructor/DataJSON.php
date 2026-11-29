<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a json-encoded object
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dataJSON.html
 *
 * @param string $data JSON-encoded object
 */
final readonly class DataJSON implements \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON
{
    use ConstructorTrait;

    public const TL = 'dataJSON';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: (string) ($data['data'] ?? ''),
        );
    }
}
