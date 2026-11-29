<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * WebRTC connection parameters
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneConnectionWebrtc.html
 *
 * @param int $id Endpoint ID
 * @param string $ip IP address
 * @param string $ipv6 IPv6 address
 * @param int $port Port
 * @param string $username Username
 * @param string $password Password
 * @param bool $turn Whether this is a TURN endpoint
 * @param bool $stun Whether this is a STUN endpoint
 */
final readonly class PhoneConnectionWebrtc implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneConnection
{
    use ConstructorTrait;

    public const TL = 'phoneConnectionWebrtc';
    public const FLAG_TRUE = ['turn', 'stun'];

    public function __construct(
        public int $id,
        public string $ip,
        public string $ipv6,
        public int $port,
        public string $username,
        public string $password,
        public bool $turn = false,
        public bool $stun = false,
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
            username: (string) ($data['username'] ?? ''),
            password: (string) ($data['password'] ?? ''),
            turn: (bool) ($data['turn'] ?? false),
            stun: (bool) ($data['stun'] ?? false),
        );
    }
}
