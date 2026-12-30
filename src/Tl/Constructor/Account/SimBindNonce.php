<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.simBindNonce attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.simBindNonce.html
 *
 * @param string $nonce
 * @param int $expires
 */
final readonly class SimBindNonce implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindNonce
{
    use ConstructorTrait;

    public const TL = 'account.simBindNonce';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $nonce,
        public int $expires,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            nonce: (string) ($data['nonce'] ?? ''),
            expires: (int) ($data['expires'] ?? 0),
        );
    }
}
