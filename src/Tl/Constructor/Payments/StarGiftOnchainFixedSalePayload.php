<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftOnchainFixedSalePayload attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftOnchainFixedSalePayload.html
 *
 * @param string $sale_address
 * @param list<Type\Payments\StarGiftOnchainOfferTxMessage> $messages
 * @param list<Type\Payments\StarGiftOnchainOfferTxMessage>|null $gasless_messages
 */
final readonly class StarGiftOnchainFixedSalePayload implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftOnchainFixedSalePayload';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $sale_address,
        public array $messages,
        public ?array $gasless_messages = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sale_address: (string) ($data['sale_address'] ?? ''),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage::class),
            gasless_messages: isset($data['gasless_messages']) ? Hydrator::list($data['gasless_messages'], \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage::class) : null,
        );
    }
}
