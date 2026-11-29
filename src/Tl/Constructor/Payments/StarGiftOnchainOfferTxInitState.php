<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftOnchainOfferTxInitState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftOnchainOfferTxInitState.html
 *
 * @param string $code
 * @param string $data
 */
final readonly class StarGiftOnchainOfferTxInitState implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxInitState
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftOnchainOfferTxInitState';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $code,
        public string $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
            data: (string) ($data['data'] ?? ''),
        );
    }
}
