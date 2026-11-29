<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New member in the group
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionChatAddUser.html
 *
 * @param list<int> $users Users that were invited to the chat
 */
final readonly class MessageActionChatAddUser implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionChatAddUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: (array) Hydrator::deep($data['users'] ?? []),
        );
    }
}
