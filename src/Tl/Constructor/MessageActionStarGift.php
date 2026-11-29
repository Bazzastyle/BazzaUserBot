<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You received a gift, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGift.html
 *
 * @param Type\StarGift $gift Info about the gift
 * @param bool $name_hidden If set, the name of the sender of the gift will be hidden if the
 *     destination user decides to display the gift on their profile
 * @param bool $saved Whether this gift was added to the destination user's profile (may be toggled
 *     using
 *     [payments.saveStarGift](https://docs.madelineproto.xyz/API_docs/methods/payments.saveStarGift.html)
 *     and fetched using
 *     [payments.getSavedStarGifts](https://docs.madelineproto.xyz/API_docs/methods/payments.getSavedStarGifts.html))
 * @param bool $converted Whether this gift was converted to [Telegram
 *     Stars](https://core.telegram.org/api/stars) and cannot be displayed on the
 *     profile anymore.
 * @param bool $upgraded This gift was upgraded to a [collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param bool $refunded This gift is not available anymore because a request to refund the payment
 *     related to this gift was made, and the money was returned.
 * @param bool $can_upgrade If set, this gift can be [upgraded to a collectible
 *     gift](https://core.telegram.org/api/gifts#upgrade-a-gift-to-a-collectible-gift);
 *     can only be set for the receiver of a gift.
 * @param bool $prepaid_upgrade The sender has already pre-paid for the upgrade of this gift to a
 *     collectible gift.
 * @param bool $upgrade_separate This service message is the notification of a [separate pre-payment
 *     for the upgrade of a gift we
 *     own](https://core.telegram.org/api/gifts#prepaying-for-someone-elses-upgrade).
 * @param bool $auction_acquired
 * @param Type\TextWithEntities|null $message Additional message from the sender of the gift
 * @param int|null $convert_stars The receiver of this gift may convert it to this many Telegram
 *     Stars, instead of displaying it on their profile page.
 *     `convert_stars` will be equal to `stars` only if the gift was
 *     bought using recently bought Telegram Stars, otherwise it will be
 *     less than `stars`.
 * @param int|null $upgrade_msg_id If set, this gift was [upgraded to a collectible
 *     gift](https://core.telegram.org/api/gifts#upgrade-a-gift-to-a-collectible-gift),
 *     and the corresponding
 *     [messageActionStarGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftUnique.html)
 *     is available at the specified message ID.
 * @param int|null $upgrade_stars The number of Telegram Stars the user can pay to [convert the gift
 *     into a collectible gift
 *     »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param Type\Peer|null $from_id Sender of the gift (unset for anonymous gifts).
 * @param Type\Peer|null $peer Receiver of the gift.
 * @param int|null $saved_id For channel gifts, ID to use in
 *     [inputSavedStarGiftChat](https://docs.madelineproto.xyz/API_docs/constructors/inputSavedStarGiftChat.html)
 *     constructors.
 * @param string|null $prepaid_upgrade_hash [Hash to prepay for a gift upgrade separately
 *     »](https://core.telegram.org/api/gifts#prepaying-for-someone-elses-upgrade).
 * @param int|null $gift_msg_id For [separate
 *     upgrades](https://core.telegram.org/api/gifts#prepaying-for-someone-elses-upgrade),
 *     the identifier of the message with the gift whose upgrade was
 *     prepaid (only valid for the receiver of the service message).
 * @param Type\Peer|null $to_id
 * @param int|null $gift_num
 */
final readonly class MessageActionStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionStarGift';
    public const FLAG_TRUE = ['name_hidden', 'saved', 'converted', 'upgraded', 'refunded', 'can_upgrade', 'prepaid_upgrade', 'upgrade_separate', 'auction_acquired'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public bool $name_hidden = false,
        public bool $saved = false,
        public bool $converted = false,
        public bool $upgraded = false,
        public bool $refunded = false,
        public bool $can_upgrade = false,
        public bool $prepaid_upgrade = false,
        public bool $upgrade_separate = false,
        public bool $auction_acquired = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
        public ?int $convert_stars = null,
        public ?int $upgrade_msg_id = null,
        public ?int $upgrade_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
        public ?int $saved_id = null,
        public ?string $prepaid_upgrade_hash = null,
        public ?int $gift_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $to_id = null,
        public ?int $gift_num = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            name_hidden: (bool) ($data['name_hidden'] ?? false),
            saved: (bool) ($data['saved'] ?? false),
            converted: (bool) ($data['converted'] ?? false),
            upgraded: (bool) ($data['upgraded'] ?? false),
            refunded: (bool) ($data['refunded'] ?? false),
            can_upgrade: (bool) ($data['can_upgrade'] ?? false),
            prepaid_upgrade: (bool) ($data['prepaid_upgrade'] ?? false),
            upgrade_separate: (bool) ($data['upgrade_separate'] ?? false),
            auction_acquired: (bool) ($data['auction_acquired'] ?? false),
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
            convert_stars: isset($data['convert_stars']) ? (int) $data['convert_stars'] : null,
            upgrade_msg_id: isset($data['upgrade_msg_id']) ? (int) $data['upgrade_msg_id'] : null,
            upgrade_stars: isset($data['upgrade_stars']) ? (int) $data['upgrade_stars'] : null,
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            saved_id: isset($data['saved_id']) ? (int) $data['saved_id'] : null,
            prepaid_upgrade_hash: isset($data['prepaid_upgrade_hash']) ? (string) $data['prepaid_upgrade_hash'] : null,
            gift_msg_id: isset($data['gift_msg_id']) ? (int) $data['gift_msg_id'] : null,
            to_id: isset($data['to_id']) ? Hydrator::object($data['to_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            gift_num: isset($data['gift_num']) ? (int) $data['gift_num'] : null,
        );
    }
}
