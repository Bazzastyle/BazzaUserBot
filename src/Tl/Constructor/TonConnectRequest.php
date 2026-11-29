<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * tonConnectRequest attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/tonConnectRequest.html
 *
 * @param int $session_id
 * @param int $msg_id
 * @param string $body
 * @param int $expires
 * @param string|null $topic
 * @param string|null $trace_id
 */
final readonly class TonConnectRequest implements \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectRequest
{
    use ConstructorTrait;

    public const TL = 'tonConnectRequest';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $session_id,
        public int $msg_id,
        public string $body,
        public int $expires,
        public ?string $topic = null,
        public ?string $trace_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            session_id: (int) ($data['session_id'] ?? 0),
            msg_id: (int) ($data['msg_id'] ?? 0),
            body: (string) ($data['body'] ?? ''),
            expires: (int) ($data['expires'] ?? 0),
            topic: isset($data['topic']) ? (string) $data['topic'] : null,
            trace_id: isset($data['trace_id']) ? (string) $data['trace_id'] : null,
        );
    }
}
