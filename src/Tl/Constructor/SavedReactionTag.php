<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a saved message reaction tag ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/savedReactionTag.html
 *
 * @param Type\Reaction $reaction [Reaction](https://core.telegram.org/api/reactions) associated to
 *     the tag.
 * @param int $count Number of messages tagged with this tag.
 * @param string|null $title Custom tag name assigned by the user (max 12 UTF-8 chars).
 */
final readonly class SavedReactionTag implements \Bazzastyle\BazzaUserBot\Tl\Type\SavedReactionTag
{
    use ConstructorTrait;

    public const TL = 'savedReactionTag';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
        public int $count,
        public ?string $title = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
            count: (int) ($data['count'] ?? 0),
            title: isset($data['title']) ? (string) $data['title'] : null,
        );
    }
}
