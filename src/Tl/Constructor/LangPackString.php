<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Translated localization string
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/langPackString.html
 *
 * @param string $key Language key
 * @param string $value Value
 */
final readonly class LangPackString implements \Bazzastyle\BazzaUserBot\Tl\Type\LangPackString
{
    use ConstructorTrait;

    public const TL = 'langPackString';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $key,
        public string $value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            key: (string) ($data['key'] ?? ''),
            value: (string) ($data['value'] ?? ''),
        );
    }
}
