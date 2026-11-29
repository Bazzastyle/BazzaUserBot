<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Exported chat invite
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatInviteExported.html
 *
 * @param string $link Chat invitation link
 * @param int $admin_id ID of the admin that created this chat invite
 * @param int $date When was this chat invite created
 * @param bool $revoked Whether this chat invite was revoked
 * @param bool $permanent Whether this chat invite has no expiration
 * @param bool $request_needed Whether users importing this invite link will have to be approved to
 *     join the channel or group
 * @param int|null $start_date When was this chat invite last modified
 * @param int|null $expire_date When does this chat invite expire
 * @param int|null $usage_limit Maximum number of users that can join using this link
 * @param int|null $usage How many users joined using this link
 * @param int|null $requested Number of users that have already used this link to join
 * @param int|null $subscription_expired For [Telegram Star subscriptions
 *     »](https://core.telegram.org/api/stars#star-subscriptions),
 *     contains the number of chat members which have already
 *     joined the chat using the link, but have already left due
 *     to expiration of their subscription.
 * @param string|null $title Custom description for the invite link, visible only to admins
 * @param Type\StarsSubscriptionPricing|null $subscription_pricing For [Telegram Star subscriptions
 *     »](https://core.telegram.org/api/stars#star-subscriptions),
 *     contains the pricing of the
 *     subscription the user must
 *     activate to join the private
 *     channel.
 */
final readonly class ChatInviteExported implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite
{
    use ConstructorTrait;

    public const TL = 'chatInviteExported';
    public const FLAG_TRUE = ['revoked', 'permanent', 'request_needed'];

    public function __construct(
        public string $link,
        public int $admin_id,
        public int $date,
        public bool $revoked = false,
        public bool $permanent = false,
        public bool $request_needed = false,
        public ?int $start_date = null,
        public ?int $expire_date = null,
        public ?int $usage_limit = null,
        public ?int $usage = null,
        public ?int $requested = null,
        public ?int $subscription_expired = null,
        public ?string $title = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing $subscription_pricing = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            link: (string) ($data['link'] ?? ''),
            admin_id: (int) ($data['admin_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            revoked: (bool) ($data['revoked'] ?? false),
            permanent: (bool) ($data['permanent'] ?? false),
            request_needed: (bool) ($data['request_needed'] ?? false),
            start_date: isset($data['start_date']) ? (int) $data['start_date'] : null,
            expire_date: isset($data['expire_date']) ? (int) $data['expire_date'] : null,
            usage_limit: isset($data['usage_limit']) ? (int) $data['usage_limit'] : null,
            usage: isset($data['usage']) ? (int) $data['usage'] : null,
            requested: isset($data['requested']) ? (int) $data['requested'] : null,
            subscription_expired: isset($data['subscription_expired']) ? (int) $data['subscription_expired'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            subscription_pricing: isset($data['subscription_pricing']) ? Hydrator::object($data['subscription_pricing'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing::class) : null,
        );
    }
}
