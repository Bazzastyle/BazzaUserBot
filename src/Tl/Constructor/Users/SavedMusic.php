<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Users;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of songs currently pinned on a user's profile, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/users.savedMusic.html
 *
 * @param int $count Total number of songs (can be bigger than `documents` depending on the passed
 *     `limit`, and the default maximum `limit` in which case pagination is required).
 * @param list<Type\Document> $documents Songs.
 */
final readonly class SavedMusic implements \Bazzastyle\BazzaUserBot\Tl\Type\Users\SavedMusic
{
    use ConstructorTrait;

    public const TL = 'users.savedMusic';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $documents,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            documents: Hydrator::list($data['documents'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
