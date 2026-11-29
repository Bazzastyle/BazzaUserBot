<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Credit card info, provided by the card's bank(s)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.bankCardData.html
 *
 * @param string $title Credit card title
 * @param list<Type\BankCardOpenUrl> $open_urls Info URL(s) provided by the card's bank(s)
 */
final readonly class BankCardData implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\BankCardData
{
    use ConstructorTrait;

    public const TL = 'payments.bankCardData';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public array $open_urls,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            open_urls: Hydrator::list($data['open_urls'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BankCardOpenUrl::class),
        );
    }
}
