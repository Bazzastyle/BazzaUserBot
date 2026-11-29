<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * One or more messages in a quick reply shortcut » were deleted.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteQuickReplyMessages.html
 *
 * @param int $shortcut_id Quick reply shortcut ID.
 * @param list<int> $messages IDs of the deleted messages.
 */
final readonly class UpdateDeleteQuickReplyMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDeleteQuickReplyMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $shortcut_id,
        public array $messages,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shortcut_id: (int) ($data['shortcut_id'] ?? 0),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
        );
    }
}
