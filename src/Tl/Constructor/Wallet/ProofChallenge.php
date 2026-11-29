<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.proofChallenge attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.proofChallenge.html
 *
 * @param string $payload
 * @param int $expires
 * @param string $domain
 */
final readonly class ProofChallenge implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\ProofChallenge
{
    use ConstructorTrait;

    public const TL = 'wallet.proofChallenge';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $payload,
        public int $expires,
        public string $domain,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            payload: (string) ($data['payload'] ?? ''),
            expires: (int) ($data['expires'] ?? 0),
            domain: (string) ($data['domain'] ?? ''),
        );
    }
}
