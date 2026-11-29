<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.chatInviteJoinResultOk attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.chatInviteJoinResultOk.html
 *
 * @param Type\Updates $updates
 */
final readonly class ChatInviteJoinResultOk implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteJoinResult
{
    use ConstructorTrait;

    public const TL = 'messages.chatInviteJoinResultOk';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Updates $updates,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            updates: Hydrator::object($data['updates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class),
        );
    }
}
