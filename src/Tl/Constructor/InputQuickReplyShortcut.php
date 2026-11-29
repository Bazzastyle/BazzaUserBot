<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Selects a quick reply shortcut by name.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputQuickReplyShortcut.html
 *
 * @param string $shortcut Shortcut name.
 */
final readonly class InputQuickReplyShortcut implements \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut
{
    use ConstructorTrait;

    public const TL = 'inputQuickReplyShortcut';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $shortcut,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shortcut: (string) ($data['shortcut'] ?? ''),
        );
    }
}
