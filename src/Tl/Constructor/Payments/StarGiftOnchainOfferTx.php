<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftOnchainOfferTx attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftOnchainOfferTx.html
 *
 * @param int $offer_id
 * @param string $offer_address
 * @param int $expires_at
 * @param Type\Payments\StarGiftOnchainOfferTxMessage $message
 * @param Type\Payments\StarGiftOnchainOfferTxMessage|null $gasless_message
 * @param int|null $rent_budget
 * @param int|null $execution_allowance
 * @param int|null $forward_amount
 * @param int|null $fine
 */
final readonly class StarGiftOnchainOfferTx implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftOnchainOfferTx';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $offer_id,
        public string $offer_address,
        public int $expires_at,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage $message,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage $gasless_message = null,
        public ?int $rent_budget = null,
        public ?int $execution_allowance = null,
        public ?int $forward_amount = null,
        public ?int $fine = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offer_id: (int) ($data['offer_id'] ?? 0),
            offer_address: (string) ($data['offer_address'] ?? ''),
            expires_at: (int) ($data['expires_at'] ?? 0),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage::class),
            gasless_message: isset($data['gasless_message']) ? Hydrator::object($data['gasless_message'], \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTxMessage::class) : null,
            rent_budget: isset($data['rent_budget']) ? (int) $data['rent_budget'] : null,
            execution_allowance: isset($data['execution_allowance']) ? (int) $data['execution_allowance'] : null,
            forward_amount: isset($data['forward_amount']) ? (int) $data['forward_amount'] : null,
            fine: isset($data['fine']) ? (int) $data['fine'] : null,
        );
    }
}
