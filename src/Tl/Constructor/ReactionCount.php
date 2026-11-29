<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reactions
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reactionCount.html
 *
 * @param Type\Reaction $reaction The reaction.
 * @param int $count Number of users that reacted with this emoji.
 * @param int|null $chosen_order If set, indicates that the current user also sent this reaction.
 *     The integer value indicates when was the reaction added: the bigger
 *     the value, the newer the reaction.
 */
final readonly class ReactionCount implements \Bazzastyle\BazzaUserBot\Tl\Type\ReactionCount
{
    use ConstructorTrait;

    public const TL = 'reactionCount';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
        public int $count,
        public ?int $chosen_order = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
            count: (int) ($data['count'] ?? 0),
            chosen_order: isset($data['chosen_order']) ? (int) $data['chosen_order'] : null,
        );
    }
}
