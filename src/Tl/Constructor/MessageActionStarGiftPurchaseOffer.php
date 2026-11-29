<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionStarGiftPurchaseOffer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftPurchaseOffer.html
 *
 * @param Type\StarGift $gift
 * @param Type\StarsAmount $price
 * @param int $expires_at
 * @param bool $accepted
 * @param bool $declined
 */
final readonly class MessageActionStarGiftPurchaseOffer implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionStarGiftPurchaseOffer';
    public const FLAG_TRUE = ['accepted', 'declined'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $price,
        public int $expires_at,
        public bool $accepted = false,
        public bool $declined = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            price: Hydrator::object($data['price'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            expires_at: (int) ($data['expires_at'] ?? 0),
            accepted: (bool) ($data['accepted'] ?? false),
            declined: (bool) ($data['declined'] ?? false),
        );
    }
}
