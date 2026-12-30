<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of gifts currently on resale ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.resaleStarGifts.html
 *
 * @param int $count Total number of results.
 * @param list<Type\StarGift> $gifts Collectible gifts on resale (may be less than `count`, in which
 *     case `next_offset` will be set).
 * @param list<Type\Chat> $chats Chats mentioned in the attributes.
 * @param list<Type\User> $users Users mentioned in the attributes.
 * @param string|null $next_offset Offset for pagination, pass this to
 *     [payments.getResaleStarGifts](https://docs.madelineproto.xyz/API_docs/methods/payments.getResaleStarGifts.html).`offset`
 *     to fetch the next results.
 * @param list<Type\StarGiftAttribute>|null $attributes Possible gift attributes, only set if
 *     [payments.getResaleStarGifts](https://docs.madelineproto.xyz/API_docs/methods/payments.getResaleStarGifts.html).`attributes_hash`
 *     is set (on the first call, it must be equal
 *     to `0`).
 * @param int|null $attributes_hash Hash of the `attributes` field, pass this to
 *     [payments.getResaleStarGifts](https://docs.madelineproto.xyz/API_docs/methods/payments.getResaleStarGifts.html).`attributes_hash`
 *     to avoid returning any attributes (flag not set) if they haven't
 *     changed.
 * @param list<Type\StarGiftAttributeCounter>|null $counters Indicates the total number of gifts
 *     that have a specific attribute, only
 *     set if
 *     [payments.getResaleStarGifts](https://docs.madelineproto.xyz/API_docs/methods/payments.getResaleStarGifts.html).`offset`
 *     is empty (since this field is not
 *     related to the current result page but
 *     to all of them, it's only returned on
 *     the first page).
 * @param int|null $unlisted_count
 */
final readonly class ResaleStarGifts implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ResaleStarGifts
{
    use ConstructorTrait;

    public const TL = 'payments.resaleStarGifts';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $gifts,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
        public ?array $attributes = null,
        public ?int $attributes_hash = null,
        public ?array $counters = null,
        public ?int $unlisted_count = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            gifts: Hydrator::list($data['gifts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
            attributes: isset($data['attributes']) ? Hydrator::list($data['attributes'], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute::class) : null,
            attributes_hash: isset($data['attributes_hash']) ? (int) $data['attributes_hash'] : null,
            counters: isset($data['counters']) ? Hydrator::list($data['counters'], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeCounter::class) : null,
            unlisted_count: isset($data['unlisted_count']) ? (int) $data['unlisted_count'] : null,
        );
    }
}
