<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a gift owned by a peer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/savedStarGift.html
 *
 * @param int $date Reception date of the gift.
 * @param Type\StarGift $gift The collectible gift.
 * @param bool $name_hidden If set, the gift sender in `from_id` and the `message` are set only for
 *     the receiver of the gift.
 * @param bool $unsaved If set, the gift is **not** pinned on the user's profile.
 * @param bool $refunded This gift was upgraded to a [collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts) and then
 *     re-downgraded to a regular gift because a request to refund the payment
 *     related to the upgrade was made, and the money was returned.
 * @param bool $can_upgrade Only set for non-collectible gifts, if they can be upgraded to a
 *     [collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param bool $pinned_to_top Whether this gift is pinned on top of the user's profile page.
 * @param bool $upgrade_separate If set, someone already [separately
 *     pre-paid](https://core.telegram.org/api/gifts#prepaying-for-someone-elses-upgrade)
 *     for the upgrade of this gift.
 * @param Type\Peer|null $from_id Sender of the gift (unset for anonymous gifts).
 * @param Type\TextWithEntities|null $message Message attached to the gift.
 * @param int|null $msg_id For gifts received by users, ID to use in
 *     [inputSavedStarGiftUser](https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftUser.html)
 *     constructors.
 * @param int|null $saved_id For gifts received by channels, ID to use in
 *     [inputSavedStarGiftChat](https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftChat.html)
 *     constructors.
 * @param int|null $convert_stars For non-collectible gifts, the receiver of this gift may convert
 *     it to this many Telegram Stars, instead of displaying it on their
 *     profile page.
 * @param int|null $upgrade_stars **Only** for **pre-paid** non-collectible gifts, the number of
 *     Telegram Stars the sender has **already paid** to [convert the
 *     gift into a collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts) (this
 *     is different from the meaning of the flag in
 *     [messageActionStarGift](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGift.html),
 *     where it signals the upgrade price for not yet upgraded gifts).
 * @param int|null $can_export_at If set, indicates that the current gift can't be [exported to the
 *     TON blockchain
 *     »](https://core.telegram.org/api/gifts#withdraw-a-collectible-gift-to-the-ton-blockchain)
 *     yet: the owner will be able to export it at the specified
 *     unixtime.
 * @param int|null $transfer_stars If set, indicates that the gift can be [transferred
 *     »](https://core.telegram.org/api/gifts#transferring-collectible-gifts)
 *     to another user by paying the specified amount of stars.
 * @param int|null $can_transfer_at If set, indicates that the current gift can't be [transferred
 *     »](https://core.telegram.org/api/gifts#transferring-collectible-gifts)
 *     yet: the owner will be able to transfer it at the specified
 *     unixtime.
 * @param int|null $can_resell_at If set, indicates that the current gift can't be [resold
 *     »](https://core.telegram.org/api/gifts#reselling-collectible-gifts)
 *     yet: the owner will be able to put it up for sale at the specified
 *     unixtime.
 * @param list<int>|null $collection_id IDs of the [collections
 *     »](https://core.telegram.org/api/gifts#gift-collections)
 *     that this gift is a part of.
 * @param string|null $prepaid_upgrade_hash [Hash to prepay for a gift upgrade separately
 *     »](https://core.telegram.org/api/gifts#prepaying-for-someone-elses-upgrade).
 * @param int|null $drop_original_details_stars
 * @param int|null $gift_num
 * @param int|null $can_craft_at
 */
final readonly class SavedStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\SavedStarGift
{
    use ConstructorTrait;

    public const TL = 'savedStarGift';
    public const FLAG_TRUE = ['name_hidden', 'unsaved', 'refunded', 'can_upgrade', 'pinned_to_top', 'upgrade_separate'];

    public function __construct(
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public bool $name_hidden = false,
        public bool $unsaved = false,
        public bool $refunded = false,
        public bool $can_upgrade = false,
        public bool $pinned_to_top = false,
        public bool $upgrade_separate = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
        public ?int $msg_id = null,
        public ?int $saved_id = null,
        public ?int $convert_stars = null,
        public ?int $upgrade_stars = null,
        public ?int $can_export_at = null,
        public ?int $transfer_stars = null,
        public ?int $can_transfer_at = null,
        public ?int $can_resell_at = null,
        public ?array $collection_id = null,
        public ?string $prepaid_upgrade_hash = null,
        public ?int $drop_original_details_stars = null,
        public ?int $gift_num = null,
        public ?int $can_craft_at = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            name_hidden: (bool) ($data['name_hidden'] ?? false),
            unsaved: (bool) ($data['unsaved'] ?? false),
            refunded: (bool) ($data['refunded'] ?? false),
            can_upgrade: (bool) ($data['can_upgrade'] ?? false),
            pinned_to_top: (bool) ($data['pinned_to_top'] ?? false),
            upgrade_separate: (bool) ($data['upgrade_separate'] ?? false),
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
            msg_id: isset($data['msg_id']) ? (int) $data['msg_id'] : null,
            saved_id: isset($data['saved_id']) ? (int) $data['saved_id'] : null,
            convert_stars: isset($data['convert_stars']) ? (int) $data['convert_stars'] : null,
            upgrade_stars: isset($data['upgrade_stars']) ? (int) $data['upgrade_stars'] : null,
            can_export_at: isset($data['can_export_at']) ? (int) $data['can_export_at'] : null,
            transfer_stars: isset($data['transfer_stars']) ? (int) $data['transfer_stars'] : null,
            can_transfer_at: isset($data['can_transfer_at']) ? (int) $data['can_transfer_at'] : null,
            can_resell_at: isset($data['can_resell_at']) ? (int) $data['can_resell_at'] : null,
            collection_id: isset($data['collection_id']) ? Hydrator::deep($data['collection_id']) : null,
            prepaid_upgrade_hash: isset($data['prepaid_upgrade_hash']) ? (string) $data['prepaid_upgrade_hash'] : null,
            drop_original_details_stars: isset($data['drop_original_details_stars']) ? (int) $data['drop_original_details_stars'] : null,
            gift_num: isset($data['gift_num']) ? (int) $data['gift_num'] : null,
            can_craft_at: isset($data['can_craft_at']) ? (int) $data['can_craft_at'] : null,
        );
    }
}
