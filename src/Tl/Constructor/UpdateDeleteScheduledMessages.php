<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Some scheduled messages were deleted (or sent) from the schedule queue of a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteScheduledMessages.html
 *
 * @param Type\Peer $peer Peer
 * @param list<int> $messages Deleted scheduled messages
 * @param list<int>|null $sent_messages If set, this update indicates that some scheduled messages
 *     were sent (not simply deleted from the schedule queue). In
 *     this case, the `messages` field will contain the scheduled
 *     message IDs for the sent messages (initially returned in
 *     [updateNewScheduledMessage](https://docs.madelineproto.xyz/API_docs/constructors/updateNewScheduledMessage.html)),
 *     and `sent_messages` will contain the real message IDs for
 *     the sent messages.
 */
final readonly class UpdateDeleteScheduledMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDeleteScheduledMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $messages,
        public ?array $sent_messages = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            sent_messages: isset($data['sent_messages']) ? Hydrator::deep($data['sent_messages']) : null,
        );
    }
}
