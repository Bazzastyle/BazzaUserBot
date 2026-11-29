<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionWalletTonConnectRequest attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionWalletTonConnectRequest.html
 *
 * @param int $session_id
 * @param int $expires
 * @param bool $accepted
 * @param bool $declined
 * @param string|null $topic
 * @param string|null $trace_id
 * @param string|null $dapp_name
 */
final readonly class MessageActionWalletTonConnectRequest implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionWalletTonConnectRequest';
    public const FLAG_TRUE = ['accepted', 'declined'];

    public function __construct(
        public int $session_id,
        public int $expires,
        public bool $accepted = false,
        public bool $declined = false,
        public ?string $topic = null,
        public ?string $trace_id = null,
        public ?string $dapp_name = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            session_id: (int) ($data['session_id'] ?? 0),
            expires: (int) ($data['expires'] ?? 0),
            accepted: (bool) ($data['accepted'] ?? false),
            declined: (bool) ($data['declined'] ?? false),
            topic: isset($data['topic']) ? (string) $data['topic'] : null,
            trace_id: isset($data['trace_id']) ? (string) $data['trace_id'] : null,
            dapp_name: isset($data['dapp_name']) ? (string) $data['dapp_name'] : null,
        );
    }
}
