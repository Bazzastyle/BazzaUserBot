<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Animations and metadata associated with message reactions »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.availableReactions.html
 *
 * @param int $hash
 * @param list<Type\AvailableReaction> $reactions Animations and metadata associated with [message
 *     reactions
 *     »](https://core.telegram.org/api/reactions)
 */
final readonly class AvailableReactions implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableReactions
{
    use ConstructorTrait;

    public const TL = 'messages.availableReactions';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $reactions,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            reactions: Hydrator::list($data['reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AvailableReaction::class),
        );
    }
}
