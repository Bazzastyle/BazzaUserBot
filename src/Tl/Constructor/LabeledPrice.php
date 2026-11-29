<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This object represents a portion of the price for goods or services.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/labeledPrice.html
 *
 * @param string $label Portion label
 * @param int $amount Price of the product in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount = 145`. See
 *     the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 */
final readonly class LabeledPrice implements \Bazzastyle\BazzaUserBot\Tl\Type\LabeledPrice
{
    use ConstructorTrait;

    public const TL = 'labeledPrice';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $label,
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            label: (string) ($data['label'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
