<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Recent t.me link to a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/recentMeUrlChat.html
 *
 * @param string $url t.me URL
 * @param int $chat_id Chat ID
 */
final readonly class RecentMeUrlChat implements \Bazzastyle\BazzaUserBot\Tl\Type\RecentMeUrl
{
    use ConstructorTrait;

    public const TL = 'recentMeUrlChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $chat_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            chat_id: (int) ($data['chat_id'] ?? 0),
        );
    }
}
