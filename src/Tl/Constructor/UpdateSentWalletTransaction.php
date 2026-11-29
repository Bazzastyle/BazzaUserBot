<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateSentWalletTransaction attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateSentWalletTransaction.html
 *
 * @param string $msg_hash
 * @param bool $gasless
 * @param Type\WalletTransaction|null $transaction
 */
final readonly class UpdateSentWalletTransaction implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateSentWalletTransaction';
    public const FLAG_TRUE = ['gasless'];

    public function __construct(
        public string $msg_hash,
        public bool $gasless = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WalletTransaction $transaction = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            msg_hash: (string) ($data['msg_hash'] ?? ''),
            gasless: (bool) ($data['gasless'] ?? false),
            transaction: isset($data['transaction']) ? Hydrator::object($data['transaction'], \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransaction::class) : null,
        );
    }
}
