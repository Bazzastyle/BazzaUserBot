<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Data center
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dcOption.html
 *
 * @param int $id DC ID
 * @param string $ip_address IP address of DC
 * @param int $port Port
 * @param bool $ipv6 Whether the specified IP is an IPv6 address
 * @param bool $media_only Whether this DC should only be used to [download or upload
 *     files](https://core.telegram.org/api/files)
 * @param bool $tcpo_only Whether this DC only supports connection with [transport
 *     obfuscation](https://core.telegram.org/mtproto/mtproto-transports#transport-obfuscation)
 * @param bool $cdn Whether this is a [CDN DC](https://core.telegram.org/cdn).
 * @param bool $static If set, this IP should be used when connecting through a proxy
 * @param bool $this_port_only If set, clients must connect using only the specified port, without
 *     trying any other port.
 * @param string|null $secret
 */
final readonly class DcOption implements \Bazzastyle\BazzaUserBot\Tl\Type\DcOption
{
    use ConstructorTrait;

    public const TL = 'dcOption';
    public const FLAG_TRUE = ['ipv6', 'media_only', 'tcpo_only', 'cdn', 'static', 'this_port_only'];

    public function __construct(
        public int $id,
        public string $ip_address,
        public int $port,
        public bool $ipv6 = false,
        public bool $media_only = false,
        public bool $tcpo_only = false,
        public bool $cdn = false,
        public bool $static = false,
        public bool $this_port_only = false,
        public ?string $secret = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            ip_address: (string) ($data['ip_address'] ?? ''),
            port: (int) ($data['port'] ?? 0),
            ipv6: (bool) ($data['ipv6'] ?? false),
            media_only: (bool) ($data['media_only'] ?? false),
            tcpo_only: (bool) ($data['tcpo_only'] ?? false),
            cdn: (bool) ($data['cdn'] ?? false),
            static: (bool) ($data['static'] ?? false),
            this_port_only: (bool) ($data['this_port_only'] ?? false),
            secret: isset($data['secret']) ? (string) $data['secret'] : null,
        );
    }
}
