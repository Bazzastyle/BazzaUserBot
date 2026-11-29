<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.encryptedSecretPhrasePart attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.encryptedSecretPhrasePart.html
 *
 * @param string $data
 */
final readonly class EncryptedSecretPhrasePart implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\EncryptedSecretPhrasePart
{
    use ConstructorTrait;

    public const TL = 'wallet.encryptedSecretPhrasePart';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: (string) ($data['data'] ?? ''),
        );
    }
}
