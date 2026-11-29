<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Users may also choose to display messages from all topics as if they were sent to a normal group,
 *     using a 'View as messages' setting in the local client.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelViewForumAsMessages.html
 *
 * @param int $channel_id The forum ID
 * @param bool $enabled The new value of the toggle.
 */
final readonly class UpdateChannelViewForumAsMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelViewForumAsMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public bool $enabled,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            enabled: (bool) ($data['enabled'] ?? false),
        );
    }
}
