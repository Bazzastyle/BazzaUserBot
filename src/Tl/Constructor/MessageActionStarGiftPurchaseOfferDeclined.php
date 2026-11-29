<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messageActionStarGiftPurchaseOfferDeclined attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftPurchaseOfferDeclined.html
 *
 * @param Type\StarGift $gift
 * @param Type\StarsAmount $price
 * @param bool $expired
 */
final readonly class MessageActionStarGiftPurchaseOfferDeclined implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionStarGiftPurchaseOfferDeclined';
    public const FLAG_TRUE = ['expired'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $price,
        public bool $expired = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            price: Hydrator::object($data['price'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            expired: (bool) ($data['expired'] ?? false),
        );
    }
}
