<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a channel/supergroup we can't access because we were banned, or for some other reason.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelForbidden.html
 *
 * @param int $id Channel ID
 * @param int $access_hash Access hash
 * @param string $title Title
 * @param bool $broadcast Is this a channel
 * @param bool $megagroup Is this a supergroup
 * @param bool $monoforum
 * @param int|null $until_date The ban is valid until the specified date
 */
final readonly class ChannelForbidden implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'channelForbidden';
    public const FLAG_TRUE = ['broadcast', 'megagroup', 'monoforum'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $title,
        public bool $broadcast = false,
        public bool $megagroup = false,
        public bool $monoforum = false,
        public ?int $until_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            broadcast: (bool) ($data['broadcast'] ?? false),
            megagroup: (bool) ($data['megagroup'] ?? false),
            monoforum: (bool) ($data['monoforum'] ?? false),
            until_date: isset($data['until_date']) ? (int) $data['until_date'] : null,
        );
    }
}
