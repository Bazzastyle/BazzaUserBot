<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a user, shared by a user with the currently logged in bot using
 *     messages.sendBotRequestedPeer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestedPeerUser.html
 *
 * @param int $user_id User ID.
 * @param string|null $first_name First name.
 * @param string|null $last_name Last name.
 * @param string|null $username Username.
 * @param Type\Photo|null $photo Profile photo.
 */
final readonly class RequestedPeerUser implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestedPeer
{
    use ConstructorTrait;

    public const TL = 'requestedPeerUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $username = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            first_name: isset($data['first_name']) ? (string) $data['first_name'] : null,
            last_name: isset($data['last_name']) ? (string) $data['last_name'] : null,
            username: isset($data['username']) ? (string) $data['username'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
        );
    }
}
