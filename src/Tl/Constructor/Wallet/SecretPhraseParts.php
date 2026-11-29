<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.secretPhraseParts attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.secretPhraseParts.html
 *
 * @param string $token
 * @param list<int> $dcs
 */
final readonly class SecretPhraseParts implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\SecretPhraseParts
{
    use ConstructorTrait;

    public const TL = 'wallet.secretPhraseParts';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $token,
        public array $dcs,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            token: (string) ($data['token'] ?? ''),
            dcs: (array) Hydrator::deep($data['dcs'] ?? []),
        );
    }
}
