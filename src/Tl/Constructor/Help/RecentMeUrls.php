<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recent t.me URLs
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.recentMeUrls.html
 *
 * @param list<Type\RecentMeUrl> $urls URLs
 * @param list<Type\Chat> $chats Chats
 * @param list<Type\User> $users Users
 */
final readonly class RecentMeUrls implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\RecentMeUrls
{
    use ConstructorTrait;

    public const TL = 'help.recentMeUrls';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $urls,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            urls: Hydrator::list($data['urls'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\RecentMeUrl::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
