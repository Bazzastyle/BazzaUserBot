<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputWalletImported attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWalletImported.html
 *
 * @param string $public_key
 * @param Type\WalletOwnershipProof $proof
 * @param string|null $anchor_public_key
 */
final readonly class InputWalletImported implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWalletReplacement
{
    use ConstructorTrait;

    public const TL = 'inputWalletImported';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $public_key,
        public \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof $proof,
        public ?string $anchor_public_key = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            public_key: (string) ($data['public_key'] ?? ''),
            proof: Hydrator::object($data['proof'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof::class),
            anchor_public_key: isset($data['anchor_public_key']) ? (string) $data['anchor_public_key'] : null,
        );
    }
}
