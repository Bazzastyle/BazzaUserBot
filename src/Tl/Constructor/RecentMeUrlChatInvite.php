<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recent t.me invite link to a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/recentMeUrlChatInvite.html
 *
 * @param string $url t.me URL
 * @param Type\ChatInvite $chat_invite Chat invitation
 */
final readonly class RecentMeUrlChatInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\RecentMeUrl
{
    use ConstructorTrait;

    public const TL = 'recentMeUrlChatInvite';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite $chat_invite,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            chat_invite: Hydrator::object($data['chat_invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite::class),
        );
    }
}
