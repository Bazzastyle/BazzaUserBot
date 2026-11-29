<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletStateEmpty attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletStateEmpty.html
 *
 * @param bool $creating
 */
final readonly class WalletStateEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletState
{
    use ConstructorTrait;

    public const TL = 'walletStateEmpty';
    public const FLAG_TRUE = ['creating'];

    public function __construct(
        public bool $creating = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            creating: (bool) ($data['creating'] ?? false),
        );
    }
}
