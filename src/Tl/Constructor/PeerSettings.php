<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of actions that are possible when interacting with this user, to be shown as suggested
 *     actions in the chat action bar », see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerSettings.html
 *
 * @param bool $report_spam Whether we can still report the user for spam
 * @param bool $add_contact Whether we can add the user as contact
 * @param bool $block_contact Whether we can block the user
 * @param bool $share_contact Whether we can share the user's contact
 * @param bool $need_contacts_exception Whether a special exception for contacts is needed
 * @param bool $report_geo Whether we can report a geogroup as irrelevant for this location
 * @param bool $autoarchived Whether this peer was automatically archived according to [privacy
 *     settings](https://docs.madelineproto.xyz/API_docs/constructors/globalPrivacySettings.html)
 *     and can be unarchived
 * @param bool $invite_members If set, this is a recently created group chat to which new members
 *     can be invited
 * @param bool $request_chat_broadcast This flag is set if `request_chat_title` and
 *     `request_chat_date` fields are set and the [join request
 *     »](https://core.telegram.org/api/invites#join-requests) is
 *     related to a channel (otherwise if only the request fields
 *     are set, the [join request
 *     »](https://core.telegram.org/api/invites#join-requests) is
 *     related to a chat).
 * @param bool $business_bot_paused This flag is set if both `business_bot_id` and
 *     `business_bot_manage_url` are set and all [connected business
 *     bots
 *     »](https://core.telegram.org/api/bots/connected-business-bots)
 *     were paused in this chat using [account.toggleConnectedBotPaused
 *     »](https://docs.madelineproto.xyz/API_docs/methods/account.toggleConnectedBotPaused.html).
 * @param bool $business_bot_can_reply This flag is set if both `business_bot_id` and
 *     `business_bot_manage_url` are set and [connected business
 *     bots
 *     »](https://core.telegram.org/api/bots/connected-business-bots)
 *     can reply to messages in this chat, as specified by the
 *     settings during [initial
 *     configuration](https://core.telegram.org/api/bots/connected-business-bots).
 * @param bool $spam
 * @param int|null $geo_distance Distance in meters between us and this peer
 * @param string|null $request_chat_title If set, this is a private chat with an administrator of a
 *     chat or channel to which the user sent a join request, and
 *     this field contains the chat/channel's title.
 * @param int|null $request_chat_date If set, this is a private chat with an administrator of a chat
 *     or channel to which the user sent a join request, and this
 *     field contains the timestamp when the [join request
 *     »](https://core.telegram.org/api/invites#join-requests) was
 *     sent.
 * @param int|null $business_bot_id Contains the ID of the [business bot
 *     »](https://core.telegram.org/api/bots/connected-business-bots)
 *     managing this chat, used to display info about the bot in the
 *     action bar.
 * @param string|null $business_bot_manage_url Contains a [deep link
 *     »](https://core.telegram.org/api/links), used to
 *     open a management menu in the business bot. This flag
 *     is set if and only if `business_bot_id` is set.
 * @param int|null $charge_paid_message_stars All users that must [pay *us*
 *     »](https://core.telegram.org/api/paid-messages) to
 *     send us private messages will have this flag set *only
 *     for us*, containing the amount of required stars, see
 *     [here »](https://core.telegram.org/api/paid-messages)
 *     for more info on paid messages.
 * @param string|null $registration_month Used to display the user's registration year and month,
 *     the string is in `MM.YYYY` format, where `MM` is the
 *     registration month (`1-12`), and `YYYY` is the
 *     registration year.
 * @param string|null $phone_country The country code of the user's phone number.
 * @param int|null $name_change_date When was the user's name last changed.
 * @param int|null $photo_change_date When was the user's photo last changed.
 * @param int|null $bot_inviter_id
 * @param int|null $bot_owner_id
 */
final readonly class PeerSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerSettings
{
    use ConstructorTrait;

    public const TL = 'peerSettings';
    public const FLAG_TRUE = ['report_spam', 'add_contact', 'block_contact', 'share_contact', 'need_contacts_exception', 'report_geo', 'autoarchived', 'invite_members', 'request_chat_broadcast', 'business_bot_paused', 'business_bot_can_reply', 'spam'];

    public function __construct(
        public bool $report_spam = false,
        public bool $add_contact = false,
        public bool $block_contact = false,
        public bool $share_contact = false,
        public bool $need_contacts_exception = false,
        public bool $report_geo = false,
        public bool $autoarchived = false,
        public bool $invite_members = false,
        public bool $request_chat_broadcast = false,
        public bool $business_bot_paused = false,
        public bool $business_bot_can_reply = false,
        public bool $spam = false,
        public ?int $geo_distance = null,
        public ?string $request_chat_title = null,
        public ?int $request_chat_date = null,
        public ?int $business_bot_id = null,
        public ?string $business_bot_manage_url = null,
        public ?int $charge_paid_message_stars = null,
        public ?string $registration_month = null,
        public ?string $phone_country = null,
        public ?int $name_change_date = null,
        public ?int $photo_change_date = null,
        public ?int $bot_inviter_id = null,
        public ?int $bot_owner_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            report_spam: (bool) ($data['report_spam'] ?? false),
            add_contact: (bool) ($data['add_contact'] ?? false),
            block_contact: (bool) ($data['block_contact'] ?? false),
            share_contact: (bool) ($data['share_contact'] ?? false),
            need_contacts_exception: (bool) ($data['need_contacts_exception'] ?? false),
            report_geo: (bool) ($data['report_geo'] ?? false),
            autoarchived: (bool) ($data['autoarchived'] ?? false),
            invite_members: (bool) ($data['invite_members'] ?? false),
            request_chat_broadcast: (bool) ($data['request_chat_broadcast'] ?? false),
            business_bot_paused: (bool) ($data['business_bot_paused'] ?? false),
            business_bot_can_reply: (bool) ($data['business_bot_can_reply'] ?? false),
            spam: (bool) ($data['spam'] ?? false),
            geo_distance: isset($data['geo_distance']) ? (int) $data['geo_distance'] : null,
            request_chat_title: isset($data['request_chat_title']) ? (string) $data['request_chat_title'] : null,
            request_chat_date: isset($data['request_chat_date']) ? (int) $data['request_chat_date'] : null,
            business_bot_id: isset($data['business_bot_id']) ? (int) $data['business_bot_id'] : null,
            business_bot_manage_url: isset($data['business_bot_manage_url']) ? (string) $data['business_bot_manage_url'] : null,
            charge_paid_message_stars: isset($data['charge_paid_message_stars']) ? (int) $data['charge_paid_message_stars'] : null,
            registration_month: isset($data['registration_month']) ? (string) $data['registration_month'] : null,
            phone_country: isset($data['phone_country']) ? (string) $data['phone_country'] : null,
            name_change_date: isset($data['name_change_date']) ? (int) $data['name_change_date'] : null,
            photo_change_date: isset($data['photo_change_date']) ? (int) $data['photo_change_date'] : null,
            bot_inviter_id: isset($data['bot_inviter_id']) ? (int) $data['bot_inviter_id'] : null,
            bot_owner_id: isset($data['bot_owner_id']) ? (int) $data['bot_owner_id'] : null,
        );
    }
}
