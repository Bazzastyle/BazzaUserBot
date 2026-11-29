<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Choose a user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requestPeerTypeUser.html
 *
 * @param bool|null $bot Whether to allow choosing only bots.
 * @param bool|null $premium Whether to allow choosing only
 *     [Premium](https://core.telegram.org/api/premium) users.
 */
final readonly class RequestPeerTypeUser implements \Bazzastyle\BazzaUserBot\Tl\Type\RequestPeerType
{
    use ConstructorTrait;

    public const TL = 'requestPeerTypeUser';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?bool $bot = null,
        public ?bool $premium = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot: isset($data['bot']) ? (bool) $data['bot'] : null,
            premium: isset($data['premium']) ? (bool) $data['premium'] : null,
        );
    }
}
