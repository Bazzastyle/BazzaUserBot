<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * tonConnectSession attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/tonConnectSession.html
 *
 * @param int $id
 * @param string $dapp_client_id
 * @param string $nonce
 * @param int $date
 * @param bool $pending
 * @param bool $closing
 * @param bool $closed
 * @param string|null $client_id
 * @param Type\TonConnectManifest|null $manifest
 * @param int|null $manifest_error
 */
final readonly class TonConnectSession implements \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession
{
    use ConstructorTrait;

    public const TL = 'tonConnectSession';
    public const FLAG_TRUE = ['pending', 'closing', 'closed'];

    public function __construct(
        public int $id,
        public string $dapp_client_id,
        public string $nonce,
        public int $date,
        public bool $pending = false,
        public bool $closing = false,
        public bool $closed = false,
        public ?string $client_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TonConnectManifest $manifest = null,
        public ?int $manifest_error = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            dapp_client_id: (string) ($data['dapp_client_id'] ?? ''),
            nonce: (string) ($data['nonce'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            pending: (bool) ($data['pending'] ?? false),
            closing: (bool) ($data['closing'] ?? false),
            closed: (bool) ($data['closed'] ?? false),
            client_id: isset($data['client_id']) ? (string) $data['client_id'] : null,
            manifest: isset($data['manifest']) ? Hydrator::object($data['manifest'], \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectManifest::class) : null,
            manifest_error: isset($data['manifest_error']) ? (int) $data['manifest_error'] : null,
        );
    }
}
