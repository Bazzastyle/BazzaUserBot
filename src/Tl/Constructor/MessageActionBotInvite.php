<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionBotInvite attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionBotInvite.html
 *
 * @param int $inviter_id
 */
final readonly class MessageActionBotInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionBotInvite';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $inviter_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            inviter_id: (int) ($data['inviter_id'] ?? 0),
        );
    }
}
