<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A gift » was upgraded to a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftUnique.html
 *
 * @param Type\StarGift $gift The collectible gift.
 * @param bool $upgrade If set, this collectible was [upgraded
 *     »](https://core.telegram.org/api/gifts#collectible-gifts) to a collectible
 *     gift from a previously received or sent (depending on the `out` flag of the
 *     containing
 *     [messageService](https://docs.madelineproto.xyz/API_docs/constructors/messageService.html))
 *     non-collectible gift.
 * @param bool $transferred If set, this collectible was transferred (either to the current user or
 *     by the current user to the other user in the private chat, depending on
 *     the `out` flag of the containing
 *     [messageService](https://docs.madelineproto.xyz/API_docs/constructors/messageService.html)).
 * @param bool $saved If set, this gift is visible on the user or channel's profile page; can only
 *     be set for the receiver of a gift.
 * @param bool $refunded This gift was upgraded to a [collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts) and then
 *     re-downgraded to a regular gift because a request to refund the payment
 *     related to the upgrade was made, and the money was returned.
 * @param bool $prepaid_upgrade The sender has pre-paid for the upgrade of this gift to a
 *     collectible gift.
 * @param bool $assigned
 * @param bool $from_offer
 * @param bool $craft
 * @param bool $name_hidden
 * @param int|null $can_export_at If set, indicates that the current gift can't be [exported to the
 *     TON blockchain
 *     »](https://core.telegram.org/api/gifts#withdraw-a-collectible-gift-to-the-ton-blockchain)
 *     yet: the owner will be able to export it at the specified
 *     unixtime.
 * @param int|null $transfer_stars If set, indicates that the gift can be [transferred
 *     »](https://core.telegram.org/api/gifts#transferring-collectible-gifts)
 *     to another user by paying the specified amount of stars.
 * @param Type\Peer|null $from_id Sender of the gift (unset for anonymous gifts).
 * @param Type\Peer|null $peer Receiver of the gift.
 * @param int|null $saved_id For channel gifts, ID to use in
 *     [inputSavedStarGiftChat](https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftChat.html)
 *     constructors.
 * @param Type\StarsAmount|null $resale_amount Resale price of the gift.
 * @param int|null $can_transfer_at If set, indicates that the current gift can't be [transferred
 *     »](https://core.telegram.org/api/gifts#transferring-collectible-gifts)
 *     yet: the owner will be able to transfer it at the specified
 *     unixtime.
 * @param int|null $can_resell_at If set, indicates that the current gift can't be [resold
 *     »](https://core.telegram.org/api/gifts#reselling-collectible-gifts)
 *     yet: the owner will be able to put it up for sale at the specified
 *     unixtime.
 * @param int|null $drop_original_details_stars
 * @param int|null $can_craft_at
 * @param Type\TextWithEntities|null $message
 */
final readonly class MessageActionStarGiftUnique implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionStarGiftUnique';
    public const FLAG_TRUE = ['upgrade', 'transferred', 'saved', 'refunded', 'prepaid_upgrade', 'assigned', 'from_offer', 'craft', 'name_hidden'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public bool $upgrade = false,
        public bool $transferred = false,
        public bool $saved = false,
        public bool $refunded = false,
        public bool $prepaid_upgrade = false,
        public bool $assigned = false,
        public bool $from_offer = false,
        public bool $craft = false,
        public bool $name_hidden = false,
        public ?int $can_export_at = null,
        public ?int $transfer_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
        public ?int $saved_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $resale_amount = null,
        public ?int $can_transfer_at = null,
        public ?int $can_resell_at = null,
        public ?int $drop_original_details_stars = null,
        public ?int $can_craft_at = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            upgrade: (bool) ($data['upgrade'] ?? false),
            transferred: (bool) ($data['transferred'] ?? false),
            saved: (bool) ($data['saved'] ?? false),
            refunded: (bool) ($data['refunded'] ?? false),
            prepaid_upgrade: (bool) ($data['prepaid_upgrade'] ?? false),
            assigned: (bool) ($data['assigned'] ?? false),
            from_offer: (bool) ($data['from_offer'] ?? false),
            craft: (bool) ($data['craft'] ?? false),
            name_hidden: (bool) ($data['name_hidden'] ?? false),
            can_export_at: isset($data['can_export_at']) ? (int) $data['can_export_at'] : null,
            transfer_stars: isset($data['transfer_stars']) ? (int) $data['transfer_stars'] : null,
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            saved_id: isset($data['saved_id']) ? (int) $data['saved_id'] : null,
            resale_amount: isset($data['resale_amount']) ? Hydrator::object($data['resale_amount'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class) : null,
            can_transfer_at: isset($data['can_transfer_at']) ? (int) $data['can_transfer_at'] : null,
            can_resell_at: isset($data['can_resell_at']) ? (int) $data['can_resell_at'] : null,
            drop_original_details_stars: isset($data['drop_original_details_stars']) ? (int) $data['drop_original_details_stars'] : null,
            can_craft_at: isset($data['can_craft_at']) ? (int) $data['can_craft_at'] : null,
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
