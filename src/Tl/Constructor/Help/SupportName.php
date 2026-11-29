<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Localized name for telegram support
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.supportName.html
 *
 * @param string $name Localized name
 */
final readonly class SupportName implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\SupportName
{
    use ConstructorTrait;

    public const TL = 'help.supportName';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
        );
    }
}
