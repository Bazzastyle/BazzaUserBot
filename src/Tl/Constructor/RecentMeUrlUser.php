<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recent t.me link to a user
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/recentMeUrlUser.html
 *
 * @param string $url URL
 * @param int $user_id User ID
 */
final readonly class RecentMeUrlUser implements \Bazzastyle\BazzaUserBot\Tl\Type\RecentMeUrl
{
    use ConstructorTrait;

    public const TL = 'recentMeUrlUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $user_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            user_id: (int) ($data['user_id'] ?? 0),
        );
    }
}
