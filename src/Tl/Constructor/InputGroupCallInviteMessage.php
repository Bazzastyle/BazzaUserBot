<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Join a group call through a messageActionConferenceCall invitation message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGroupCallInviteMessage.html
 *
 * @param int $msg_id ID of the
 *     [messageActionConferenceCall](https://docs.madelineproto.xyz/API_docs/constructors/messageActionConferenceCall.html).
 */
final readonly class InputGroupCallInviteMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall
{
    use ConstructorTrait;

    public const TL = 'inputGroupCallInviteMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $msg_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            msg_id: (int) ($data['msg_id'] ?? 0),
        );
    }
}
