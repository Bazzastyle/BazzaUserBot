<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A quick reply shortcut » was deleted. This will not emit updateDeleteQuickReplyMessages updates,
 *     even if all the messages in the shortcut are also deleted by this update.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteQuickReply.html
 *
 * @param int $shortcut_id ID of the quick reply shortcut that was deleted.
 */
final readonly class UpdateDeleteQuickReply implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDeleteQuickReply';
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
