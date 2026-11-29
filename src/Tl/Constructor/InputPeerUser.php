<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a user for further interaction.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerUser.html
 *
 * @param int $user_id User identifier
 * @param int $access_hash **access_hash** value from the
 *     [user](https://docs.madelineproto.xyz/API_docs/constructors/user.html)
 *     constructor
 */
final readonly class InputPeerUser implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer
{
    use ConstructorTrait;

    public const TL = 'inputPeerUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
