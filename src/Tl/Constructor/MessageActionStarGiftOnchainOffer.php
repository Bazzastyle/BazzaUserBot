<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionStarGiftOnchainOffer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftOnchainOffer.html
 *
 * @param int $offer_id
 * @param Type\StarGift $gift
 * @param int $amount
 * @param int $fee_bps
 * @param int $expires_at
 * @param string $offer_address
 * @param bool $accepted
 * @param bool $declined
 * @param bool $cancelled
 * @param bool $expired
 * @param bool $settled
 * @param bool $buyer
 * @param bool $cancelling
 * @param int|null $buyer_refund
 * @param int|null $fine
 */
final readonly class MessageActionStarGiftOnchainOffer implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionStarGiftOnchainOffer';
    public const FLAG_TRUE = ['accepted', 'declined', 'cancelled', 'expired', 'settled', 'buyer', 'cancelling'];

    public function __construct(
        public int $offer_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public int $amount,
        public int $fee_bps,
        public int $expires_at,
        public string $offer_address,
        public bool $accepted = false,
        public bool $declined = false,
        public bool $cancelled = false,
        public bool $expired = false,
        public bool $settled = false,
        public bool $buyer = false,
        public bool $cancelling = false,
        public ?int $buyer_refund = null,
        public ?int $fine = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offer_id: (int) ($data['offer_id'] ?? 0),
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            amount: (int) ($data['amount'] ?? 0),
            fee_bps: (int) ($data['fee_bps'] ?? 0),
            expires_at: (int) ($data['expires_at'] ?? 0),
            offer_address: (string) ($data['offer_address'] ?? ''),
            accepted: (bool) ($data['accepted'] ?? false),
            declined: (bool) ($data['declined'] ?? false),
            cancelled: (bool) ($data['cancelled'] ?? false),
            expired: (bool) ($data['expired'] ?? false),
            settled: (bool) ($data['settled'] ?? false),
            buyer: (bool) ($data['buyer'] ?? false),
            cancelling: (bool) ($data['cancelling'] ?? false),
            buyer_refund: isset($data['buyer_refund']) ? (int) $data['buyer_refund'] : null,
            fine: isset($data['fine']) ? (int) $data['fine'] : null,
        );
    }
}
