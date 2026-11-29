<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Users;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This subset of the songs currently pinned on a user's profile hasn't changed, see here » for
 *     more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/users.savedMusicNotModified.html
 *
 * @param int $count Total number of songs on the user's profile.
 */
final readonly class SavedMusicNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Users\SavedMusic
{
    use ConstructorTrait;

    public const TL = 'users.savedMusicNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
        );
    }
}
