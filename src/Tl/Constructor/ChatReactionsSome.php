<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Some reactions are allowed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatReactionsSome.html
 *
 * @param list<Type\Reaction> $reactions Allowed set of reactions: the
 *     [reactions_in_chat_max](https://core.telegram.org/api/config#reactions-in-chat-max)
 *     configuration field indicates the maximum number of
 *     reactions that can be specified in this field.
 */
final readonly class ChatReactionsSome implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions
{
    use ConstructorTrait;

    public const TL = 'chatReactionsSome';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $reactions,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reactions: Hydrator::list($data['reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
        );
    }
}
