<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a Telegram Star subscription ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsSubscription.html
 *
 * @param string $id Subscription ID.
 * @param Type\Peer $peer Identifier of the associated private chat.
 * @param int $until_date Expiration date of the current subscription period.
 * @param Type\StarsSubscriptionPricing $pricing Pricing of the subscription in Telegram Stars.
 * @param bool $canceled Whether this subscription was cancelled.
 * @param bool $can_refulfill Whether we left the associated private channel, but we can still
 *     rejoin it using
 *     [payments.fulfillStarsSubscription](https://docs.madelineproto.xyz/API_docs/methods/payments.fulfillStarsSubscription.html)
 *     because the current subscription period hasn't expired yet.
 * @param bool $missing_balance Whether this subscription has expired because there are not enough
 *     stars on the user's balance to extend it.
 * @param bool $bot_canceled Set if this [bot
 *     subscription](https://core.telegram.org/api/subscriptions#bot-subscriptions)
 *     was cancelled by the bot
 * @param string|null $chat_invite_hash Invitation link, used to renew the subscription after
 *     cancellation or expiration.
 * @param string|null $title For bot subscriptions, the title of the subscription invoice
 * @param Type\WebDocument|null $photo For bot subscriptions, the photo from the subscription
 *     invoice
 * @param string|null $invoice_slug For bot subscriptions, the
 *     [identifier](https://core.telegram.org/api/links#invoice-links)
 *     of the subscription invoice
 */
final readonly class StarsSubscription implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscription
{
    use ConstructorTrait;

    public const TL = 'starsSubscription';
    public const FLAG_TRUE = ['canceled', 'can_refulfill', 'missing_balance', 'bot_canceled'];

    public function __construct(
        public string $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $until_date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing $pricing,
        public bool $canceled = false,
        public bool $can_refulfill = false,
        public bool $missing_balance = false,
        public bool $bot_canceled = false,
        public ?string $chat_invite_hash = null,
        public ?string $title = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WebDocument $photo = null,
        public ?string $invoice_slug = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            until_date: (int) ($data['until_date'] ?? 0),
            pricing: Hydrator::object($data['pricing'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing::class),
            canceled: (bool) ($data['canceled'] ?? false),
            can_refulfill: (bool) ($data['can_refulfill'] ?? false),
            missing_balance: (bool) ($data['missing_balance'] ?? false),
            bot_canceled: (bool) ($data['bot_canceled'] ?? false),
            chat_invite_hash: isset($data['chat_invite_hash']) ? (string) $data['chat_invite_hash'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument::class) : null,
            invoice_slug: isset($data['invoice_slug']) ? (string) $data['invoice_slug'] : null,
        );
    }
}
