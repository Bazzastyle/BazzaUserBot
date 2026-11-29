<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Deleted localization string
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/langPackStringDeleted.html
 *
 * @param string $key Localization key
 */
final readonly class LangPackStringDeleted implements \Bazzastyle\BazzaUserBot\Tl\Type\LangPackString
{
    use ConstructorTrait;

    public const TL = 'langPackStringDeleted';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $key,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            key: (string) ($data['key'] ?? ''),
        );
    }
}
