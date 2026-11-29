<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to fetch info about a Telegram Star transaction ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStarsTransaction.html
 *
 * @param string $id Transaction ID.
 * @param bool $refund If set, fetches info about the refund transaction for this transaction.
 */
final readonly class InputStarsTransaction implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStarsTransaction
{
    use ConstructorTrait;

    public const TL = 'inputStarsTransaction';
    public const FLAG_TRUE = ['refund'];

    public function __construct(
        public string $id,
        public bool $refund = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            refund: (bool) ($data['refund'] ?? false),
        );
    }
}
