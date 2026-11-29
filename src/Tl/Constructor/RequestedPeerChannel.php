<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a channel/supergroup, shared by a user with the currently logged in bot using
 *     messages.sendBotRequestedPeer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestedPeerChannel.html
 *
 * @param int $channel_id Channel/supergroup ID.
 * @param string|null $title Channel/supergroup title.
 * @param string|null $username Channel/supergroup username.
 * @param Type\Photo|null $photo Channel/supergroup photo.
 */
final readonly class RequestedPeerChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestedPeer
{
    use ConstructorTrait;

    public const TL = 'requestedPeerChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public ?string $title = null,
        public ?string $username = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            title: isset($data['title']) ? (string) $data['title'] : null,
            username: isset($data['username']) ? (string) $data['username'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
        );
    }
}
