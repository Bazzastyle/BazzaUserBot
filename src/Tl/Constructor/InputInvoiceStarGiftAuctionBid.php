<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputInvoiceStarGiftAuctionBid attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGiftAuctionBid.html
 *
 * @param int $gift_id
 * @param int $bid_amount
 * @param bool $hide_name
 * @param bool $update_bid
 * @param Type\InputPeer|null $peer
 * @param Type\TextWithEntities|null $message
 */
final readonly class InputInvoiceStarGiftAuctionBid implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGiftAuctionBid';
    public const FLAG_TRUE = ['hide_name', 'update_bid'];

    public function __construct(
        public int $gift_id,
        public int $bid_amount,
        public bool $hide_name = false,
        public bool $update_bid = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift_id: (int) ($data['gift_id'] ?? 0),
            bid_amount: (int) ($data['bid_amount'] ?? 0),
            hide_name: (bool) ($data['hide_name'] ?? false),
            update_bid: (bool) ($data['update_bid'] ?? false),
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class) : null,
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
