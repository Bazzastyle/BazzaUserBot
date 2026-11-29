<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chat invite info
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatInvite.html
 *
 * @param string $title Chat/supergroup/channel title
 * @param Type\Photo $photo Chat/supergroup/channel photo
 * @param int $participants_count Participant count
 * @param int $color [Profile color palette ID](https://core.telegram.org/api/colors)
 * @param bool $channel Whether this is a
 *     [channel/supergroup](https://core.telegram.org/api/channel) or a [normal
 *     group](https://core.telegram.org/api/channel)
 * @param bool $broadcast Whether this is a [channel](https://core.telegram.org/api/channel)
 * @param bool $public Whether this is a public
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 * @param bool $megagroup Whether this is a [supergroup](https://core.telegram.org/api/channel)
 * @param bool $request_needed Whether the [join request
 *     »](https://core.telegram.org/api/invites#join-requests) must be
 *     first approved by an administrator
 * @param bool $verified Is this chat or channel verified by Telegram?
 * @param bool $scam This chat is probably a scam
 * @param bool $fake If set, this chat was reported by many users as a fake or scam: be careful when
 *     interacting with it.
 * @param bool $can_refulfill_subscription If set, indicates that the user has already paid for the
 *     associated [Telegram Star subscriptions
 *     »](https://core.telegram.org/api/stars#star-subscriptions)
 *     and it hasn't expired yet, so they may re-join the
 *     channel using
 *     [messages.importChatInvite](https://docs.madelineproto.xyz/API_docs/methods/messages.importChatInvite.html)
 *     without repeating the payment.
 * @param string|null $about Description of the group of channel
 * @param list<Type\User>|null $participants A few of the participants that are in the group
 * @param Type\StarsSubscriptionPricing|null $subscription_pricing For [Telegram Star subscriptions
 *     »](https://core.telegram.org/api/stars#star-subscriptions),
 *     contains the pricing of the
 *     subscription the user must
 *     activate to join the private
 *     channel.
 * @param int|null $subscription_form_id For [Telegram Star subscriptions
 *     »](https://core.telegram.org/api/stars#star-subscriptions),
 *     the ID of the payment form for the subscription.
 * @param Type\BotVerification|null $bot_verification Describes a [bot verification icon
 *     »](https://core.telegram.org/api/bots/verification).
 */
final readonly class ChatInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite
{
    use ConstructorTrait;

    public const TL = 'chatInvite';
    public const FLAG_TRUE = ['channel', 'broadcast', 'public', 'megagroup', 'request_needed', 'verified', 'scam', 'fake', 'can_refulfill_subscription'];

    public function __construct(
        public string $title,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo,
        public int $participants_count,
        public int $color,
        public bool $channel = false,
        public bool $broadcast = false,
        public bool $public = false,
        public bool $megagroup = false,
        public bool $request_needed = false,
        public bool $verified = false,
        public bool $scam = false,
        public bool $fake = false,
        public bool $can_refulfill_subscription = false,
        public ?string $about = null,
        public ?array $participants = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing $subscription_pricing = null,
        public ?int $subscription_form_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotVerification $bot_verification = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            participants_count: (int) ($data['participants_count'] ?? 0),
            color: (int) ($data['color'] ?? 0),
            channel: (bool) ($data['channel'] ?? false),
            broadcast: (bool) ($data['broadcast'] ?? false),
            public: (bool) ($data['public'] ?? false),
            megagroup: (bool) ($data['megagroup'] ?? false),
            request_needed: (bool) ($data['request_needed'] ?? false),
            verified: (bool) ($data['verified'] ?? false),
            scam: (bool) ($data['scam'] ?? false),
            fake: (bool) ($data['fake'] ?? false),
            can_refulfill_subscription: (bool) ($data['can_refulfill_subscription'] ?? false),
            about: isset($data['about']) ? (string) $data['about'] : null,
            participants: isset($data['participants']) ? Hydrator::list($data['participants'], \Bazzastyle\BazzaUserBot\Tl\Type\User::class) : null,
            subscription_pricing: isset($data['subscription_pricing']) ? Hydrator::object($data['subscription_pricing'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing::class) : null,
            subscription_form_id: isset($data['subscription_form_id']) ? (int) $data['subscription_form_id'] : null,
            bot_verification: isset($data['bot_verification']) ? Hydrator::object($data['bot_verification'], \Bazzastyle\BazzaUserBot\Tl\Type\BotVerification::class) : null,
        );
    }
}
