<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a Telegram Stars or TON transaction ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTransaction.html
 *
 * @param string $id Transaction ID.
 * @param Type\StarsAmount $amount Amount of Telegram Stars or TON.
 * @param int $date Date of the transaction (unixtime).
 * @param Type\StarsTransactionPeer $peer Source of the incoming transaction, or its recipient for
 *     outgoing transactions.
 * @param bool $refund Whether this transaction is a refund.
 * @param bool $pending The transaction is currently pending.
 * @param bool $failed This transaction has failed.
 * @param bool $gift This transaction was a gift from the user in `peer.peer`.
 * @param bool $reaction This transaction is a [paid reaction
 *     »](https://core.telegram.org/api/reactions#paid-reactions).
 * @param bool $stargift_upgrade This transaction pays for the upgrade of a gift to a [collectible
 *     gift »](https://core.telegram.org/api/gifts#collectible-gifts).
 * @param bool $business_transfer This transaction transfers stars from the balance of a user
 *     account [connected to a business
 *     bot](https://core.telegram.org/api/bots/connected-business-bots),
 *     to the balance of the business bot, see [here
 *     »](https://core.telegram.org/api/stars#transferring-stars-from-a-business-account-to-the-business-bot)
 *     for more info.
 * @param bool $stargift_resale This transaction is related to the [resale of a collectible gift
 *     »](https://core.telegram.org/api/gifts#reselling-collectible-gifts).
 * @param bool $posts_search Represents payment for a [paid global post search
 *     »](https://core.telegram.org/api/search#posts-tab).
 * @param bool $stargift_prepaid_upgrade Represents payment for a [separate prepaid upgrade of a
 *     gift](https://core.telegram.org/api/gifts#prepaying-for-someone-elses-upgrade).
 * @param bool $stargift_drop_original_details
 * @param bool $phonegroup_message
 * @param bool $stargift_auction_bid
 * @param bool $offer
 * @param string|null $title For transactions with bots, title of the bought product.
 * @param string|null $description For transactions with bots, description of the bought product.
 * @param Type\WebDocument|null $photo For transactions with bots, photo of the bought product.
 * @param int|null $transaction_date If neither `pending` nor `failed` are set, the transaction was
 *     completed successfully, and this field will contain the point
 *     in time (Unix timestamp) when the withdrawal was completed
 *     successfully.
 * @param string|null $transaction_url If neither `pending` nor `failed` are set, the transaction
 *     was completed successfully, and this field will contain a URL
 *     where the withdrawal transaction can be viewed.
 * @param string|null $bot_payload Bot specified invoice payload (i.e. the `payload` passed to
 *     [inputMediaInvoice](https://docs.madelineproto.xyz/API_docs/constructors/inputMediaInvoice.html)
 *     when [creating the
 *     invoice](https://core.telegram.org/api/payments)).
 * @param int|null $msg_id For [paid media transactions
 *     »](https://core.telegram.org/api/paid-media), message ID of the paid
 *     media posted to `peer.peer` (can point to a deleted message; either way,
 *     `extended_media` will always contain the bought media).
 * @param list<Type\MessageMedia>|null $extended_media The purchased [paid media
 *     »](https://core.telegram.org/api/paid-media).
 * @param int|null $subscription_period The number of seconds between consecutive Telegram Star
 *     debiting for [Telegram Star subscriptions
 *     »](https://core.telegram.org/api/stars#star-subscriptions).
 * @param int|null $giveaway_post_id ID of the message containing the
 *     [messageMediaGiveaway](https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGiveaway.html),
 *     for incoming [star giveaway
 *     prizes](https://core.telegram.org/api/giveaways#star-giveaways).
 * @param Type\StarGift|null $stargift This transaction indicates a purchase or a sale (conversion
 *     back to Stars) of a [gift
 *     »](https://core.telegram.org/api/stars).
 * @param int|null $floodskip_number This transaction is payment for [paid bot
 *     broadcasts](https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once).
 *     Paid broadcasts are only allowed if the `allow_paid_floodskip`
 *     parameter of
 *     [messages.sendMessage](https://docs.madelineproto.xyz/API_docs/methods/messages.sendMessage.html)
 *     and other message sending methods is set while trying to
 *     broadcast more than 30 messages per second to bot users. The
 *     integer value returned by this flag indicates the number of
 *     billed API calls.
 * @param int|null $starref_commission_permille This transaction is the receival (or refund) of an
 *     [affiliate
 *     commission](https://core.telegram.org/api/bots/referrals)
 *     (i.e. this is the transaction received by the peer
 *     that created the [referral
 *     link](https://core.telegram.org/api/links#referral-links),
 *     flag 17 is for transactions made by users that
 *     imported the referral link).
 * @param Type\Peer|null $starref_peer For transactions made by [referred
 *     users](https://core.telegram.org/api/bots/referrals), the
 *     peer that received the affiliate commission.
 * @param Type\StarsAmount|null $starref_amount For transactions made by [referred
 *     users](https://core.telegram.org/api/bots/referrals),
 *     the amount of Telegram Stars received by the
 *     affiliate, can be negative for refunds.
 * @param int|null $paid_messages This transaction is related to the reception or transmission of a
 *     [paid message »](https://core.telegram.org/api/paid-messages).
 * @param int|null $premium_gift_months This transaction indicates the payment for a [gifted
 *     Telegram Premium subscription
 *     »](https://core.telegram.org/api/premium#gifting-telegram-premium).
 * @param int|null $ads_proceeds_from_date Indicates that this is payment for ad revenue from the
 *     specified unixtime (always set together with
 *     **ads_proceeds_to_date**).
 * @param int|null $ads_proceeds_to_date Indicates that this is payment for ad revenue to the
 *     specified unixtime.
 */
final readonly class StarsTransaction implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransaction
{
    use ConstructorTrait;

    public const TL = 'starsTransaction';
    public const FLAG_TRUE = ['refund', 'pending', 'failed', 'gift', 'reaction', 'stargift_upgrade', 'business_transfer', 'stargift_resale', 'posts_search', 'stargift_prepaid_upgrade', 'stargift_drop_original_details', 'phonegroup_message', 'stargift_auction_bid', 'offer'];

    public function __construct(
        public string $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $amount,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransactionPeer $peer,
        public bool $refund = false,
        public bool $pending = false,
        public bool $failed = false,
        public bool $gift = false,
        public bool $reaction = false,
        public bool $stargift_upgrade = false,
        public bool $business_transfer = false,
        public bool $stargift_resale = false,
        public bool $posts_search = false,
        public bool $stargift_prepaid_upgrade = false,
        public bool $stargift_drop_original_details = false,
        public bool $phonegroup_message = false,
        public bool $stargift_auction_bid = false,
        public bool $offer = false,
        public ?string $title = null,
        public ?string $description = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
        public ?int $transaction_date = null,
        public ?string $transaction_url = null,
        public ?string $bot_payload = null,
        public ?int $msg_id = null,
        public ?array $extended_media = null,
        public ?int $subscription_period = null,
        public ?int $giveaway_post_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarGift $stargift = null,
        public ?int $floodskip_number = null,
        public ?int $starref_commission_permille = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $starref_peer = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $starref_amount = null,
        public ?int $paid_messages = null,
        public ?int $premium_gift_months = null,
        public ?int $ads_proceeds_from_date = null,
        public ?int $ads_proceeds_to_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            amount: Hydrator::object($data['amount'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            date: (int) ($data['date'] ?? 0),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsTransactionPeer::class),
            refund: (bool) ($data['refund'] ?? false),
            pending: (bool) ($data['pending'] ?? false),
            failed: (bool) ($data['failed'] ?? false),
            gift: (bool) ($data['gift'] ?? false),
            reaction: (bool) ($data['reaction'] ?? false),
            stargift_upgrade: (bool) ($data['stargift_upgrade'] ?? false),
            business_transfer: (bool) ($data['business_transfer'] ?? false),
            stargift_resale: (bool) ($data['stargift_resale'] ?? false),
            posts_search: (bool) ($data['posts_search'] ?? false),
            stargift_prepaid_upgrade: (bool) ($data['stargift_prepaid_upgrade'] ?? false),
            stargift_drop_original_details: (bool) ($data['stargift_drop_original_details'] ?? false),
            phonegroup_message: (bool) ($data['phonegroup_message'] ?? false),
            stargift_auction_bid: (bool) ($data['stargift_auction_bid'] ?? false),
            offer: (bool) ($data['offer'] ?? false),
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            transaction_date: isset($data['transaction_date']) ? (int) $data['transaction_date'] : null,
            transaction_url: isset($data['transaction_url']) ? (string) $data['transaction_url'] : null,
            bot_payload: isset($data['bot_payload']) ? (string) $data['bot_payload'] : null,
            msg_id: isset($data['msg_id']) ? (int) $data['msg_id'] : null,
            extended_media: isset($data['extended_media']) ? Hydrator::list($data['extended_media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            subscription_period: isset($data['subscription_period']) ? (int) $data['subscription_period'] : null,
            giveaway_post_id: isset($data['giveaway_post_id']) ? (int) $data['giveaway_post_id'] : null,
            stargift: isset($data['stargift']) ? Hydrator::object($data['stargift'], \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class) : null,
            floodskip_number: isset($data['floodskip_number']) ? (int) $data['floodskip_number'] : null,
            starref_commission_permille: isset($data['starref_commission_permille']) ? (int) $data['starref_commission_permille'] : null,
            starref_peer: isset($data['starref_peer']) ? Hydrator::object($data['starref_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            starref_amount: isset($data['starref_amount']) ? Hydrator::object($data['starref_amount'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class) : null,
            paid_messages: isset($data['paid_messages']) ? (int) $data['paid_messages'] : null,
            premium_gift_months: isset($data['premium_gift_months']) ? (int) $data['premium_gift_months'] : null,
            ads_proceeds_from_date: isset($data['ads_proceeds_from_date']) ? (int) $data['ads_proceeds_from_date'] : null,
            ads_proceeds_to_date: isset($data['ads_proceeds_to_date']) ? (int) $data['ads_proceeds_to_date'] : null,
        );
    }
}
