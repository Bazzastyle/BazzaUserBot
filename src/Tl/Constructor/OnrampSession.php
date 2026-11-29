<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * onrampSession attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/onrampSession.html
 *
 * @param string $provider
 * @param string $session_id
 * @param string $url
 * @param int $expires_date
 */
final readonly class OnrampSession implements \Bazzastyle\BazzaUserBot\Tl\Type\OnrampSession
{
    use ConstructorTrait;

    public const TL = 'onrampSession';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $provider,
        public string $session_id,
        public string $url,
        public int $expires_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            provider: (string) ($data['provider'] ?? ''),
            session_id: (string) ($data['session_id'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            expires_date: (int) ($data['expires_date'] ?? 0),
        );
    }
}
