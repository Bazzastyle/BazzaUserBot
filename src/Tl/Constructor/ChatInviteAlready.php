<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user has already joined this chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatInviteAlready.html
 *
 * @param Type\Chat $chat The chat connected to the invite
 */
final readonly class ChatInviteAlready implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite
{
    use ConstructorTrait;

    public const TL = 'chatInviteAlready';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Chat $chat,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat: Hydrator::object($data['chat'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
        );
    }
}
