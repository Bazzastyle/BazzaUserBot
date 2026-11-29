<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Selects a quick reply shortcut by its numeric ID.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputQuickReplyShortcutId.html
 *
 * @param int $shortcut_id Shortcut ID.
 */
final readonly class InputQuickReplyShortcutId implements \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut
{
    use ConstructorTrait;

    public const TL = 'inputQuickReplyShortcutId';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $shortcut_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shortcut_id: (int) ($data['shortcut_id'] ?? 0),
        );
    }
}
