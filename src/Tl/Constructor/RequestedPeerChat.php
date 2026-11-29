<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a chat, shared by a user with the currently logged in bot using
 *     messages.sendBotRequestedPeer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestedPeerChat.html
 *
 * @param int $chat_id Chat ID.
 * @param string|null $title Chat title.
 * @param Type\Photo|null $photo Chat photo.
 */
final readonly class RequestedPeerChat implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestedPeer
{
    use ConstructorTrait;

    public const TL = 'requestedPeerChat';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $chat_id,
        public ?string $title = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chat_id: (int) ($data['chat_id'] ?? 0),
            title: isset($data['title']) ? (string) $data['title'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
        );
    }
}
