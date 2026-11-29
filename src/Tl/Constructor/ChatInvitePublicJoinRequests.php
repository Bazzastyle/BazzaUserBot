<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used in updates and in the channel log to indicate when a user is requesting to join or has
 *     joined a discussion group
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatInvitePublicJoinRequests.html
 */
final readonly class ChatInvitePublicJoinRequests implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite
{
    use ConstructorTrait;

    public const TL = 'chatInvitePublicJoinRequests';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
