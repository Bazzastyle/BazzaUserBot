<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Identifies an endpoint that can be used to connect to the other user in a phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneConnection.html
 *
 * @param int $id Endpoint ID
 * @param string $ip IP address of endpoint
 * @param string $ipv6 IPv6 address of endpoint
 * @param int $port Port ID
 * @param string $peer_tag
 * @param bool $tcp Whether TCP should be used
 */
final readonly class PhoneConnection implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneConnection
{
    use ConstructorTrait;

    public const TL = 'phoneConnection';
    public const FLAG_TRUE = ['tcp'];

    public function __construct(
        public int $id,
        public string $ip,
        public string $ipv6,
        public int $port,
        public string $peer_tag,
        public bool $tcp = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            ip: (string) ($data['ip'] ?? ''),
            ipv6: (string) ($data['ipv6'] ?? ''),
            port: (int) ($data['port'] ?? 0),
            peer_tag: (string) ($data['peer_tag'] ?? ''),
            tcp: (bool) ($data['tcp'] ?? false),
        );
    }
}
