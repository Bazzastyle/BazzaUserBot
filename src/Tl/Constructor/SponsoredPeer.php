<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A sponsored peer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sponsoredPeer.html
 *
 * @param string $random_id ID of the sponsored peer, to be passed to
 *     [messages.viewSponsoredMessage](https://docs.madelineproto.xyz/API_docs/methods/messages.viewSponsoredMessage.html),
 *     [messages.clickSponsoredMessage](https://docs.madelineproto.xyz/API_docs/methods/messages.clickSponsoredMessage.html)
 *     or
 *     [messages.reportSponsoredMessage](https://docs.madelineproto.xyz/API_docs/methods/messages.reportSponsoredMessage.html)
 *     (the same methods used for [sponsored messages
 *     &amp;raquo](https://core.telegram.org/api/sponsored-messages)).
 * @param Type\Peer $peer The sponsored peer.
 * @param string|null $sponsor_info If set, contains additional information about the sponsor to be
 *     shown along with the peer.
 * @param string|null $additional_info If set, contains additional information about the sponsored
 *     message to be shown along with the peer.
 */
final readonly class SponsoredPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\SponsoredPeer
{
    use ConstructorTrait;

    public const TL = 'sponsoredPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $random_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public ?string $sponsor_info = null,
        public ?string $additional_info = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            random_id: (string) ($data['random_id'] ?? ''),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            sponsor_info: isset($data['sponsor_info']) ? (string) $data['sponsor_info'] : null,
            additional_info: isset($data['additional_info']) ? (string) $data['additional_info'] : null,
        );
    }
}
