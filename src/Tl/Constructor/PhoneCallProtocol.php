<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Protocol info for libtgvoip
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallProtocol.html
 *
 * @param int $min_layer Minimum layer for remote libtgvoip
 * @param int $max_layer Maximum layer for remote libtgvoip
 * @param list<string> $library_versions When using
 *     [phone.requestCall](https://docs.madelineproto.xyz/API_docs/methods/phone.requestCall.html)
 *     and
 *     [phone.acceptCall](https://docs.madelineproto.xyz/API_docs/methods/phone.acceptCall.html),
 *     specify all library versions supported by the client. The
 *     server will merge and choose the best library version
 *     supported by both peers, returning only the best value in
 *     the result of the callee's
 *     [phone.acceptCall](https://docs.madelineproto.xyz/API_docs/methods/phone.acceptCall.html)
 *     and in the
 *     [phoneCallAccepted](https://docs.madelineproto.xyz/API_docs/constructors/phoneCallAccepted.html)
 *     update received by the caller.
 * @param bool $udp_p2p Whether to allow P2P connection to the other participant
 * @param bool $udp_reflector Whether to allow connection to the other participants through the
 *     reflector servers
 */
final readonly class PhoneCallProtocol implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol
{
    use ConstructorTrait;

    public const TL = 'phoneCallProtocol';
    public const FLAG_TRUE = ['udp_p2p', 'udp_reflector'];

    public function __construct(
        public int $min_layer,
        public int $max_layer,
        public array $library_versions,
        public bool $udp_p2p = false,
        public bool $udp_reflector = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            min_layer: (int) ($data['min_layer'] ?? 0),
            max_layer: (int) ($data['max_layer'] ?? 0),
            library_versions: (array) Hydrator::deep($data['library_versions'] ?? []),
            udp_p2p: (bool) ($data['udp_p2p'] ?? false),
            udp_reflector: (bool) ($data['udp_reflector'] ?? false),
        );
    }
}
