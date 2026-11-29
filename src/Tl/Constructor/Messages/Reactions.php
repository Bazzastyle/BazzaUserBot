<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of message reactions
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.reactions.html
 *
 * @param int $hash Hash used for caching, can also be locally regenerated using the algorithm
 *     specified [here »](https://core.telegram.org/api/reactions#recent-reactions).
 * @param list<Type\Reaction> $reactions Reactions
 */
final readonly class Reactions implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions
{
    use ConstructorTrait;

    public const TL = 'messages.reactions';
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
            reactions: Hydrator::list($data['reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
        );
    }
}
