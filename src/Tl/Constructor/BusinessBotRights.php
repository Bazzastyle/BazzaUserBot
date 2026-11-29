<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Business bot rights.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessBotRights.html
 *
 * @param bool $reply Whether the bot can send and edit messages in private chats that had incoming
 *     messages in the last 24 hours.
 * @param bool $read_messages Whether the bot can mark incoming private messages as read.
 * @param bool $delete_sent_messages Whether the bot can delete messages sent by the bot.
 * @param bool $delete_received_messages Whether the bot can delete received private messages in
 *     managed chats.
 * @param bool $edit_name Whether the bot can edit the first and last name of the business account.
 * @param bool $edit_bio Whether the bot can edit the bio of the business account.
 * @param bool $edit_profile_photo Whether the bot can edit the profile photo of the business
 *     account.
 * @param bool $edit_username Whether the bot can edit the username of the business account.
 * @param bool $view_gifts Whether the bot can view gifts and the amount of Telegram Stars owned by
 *     the business account.
 * @param bool $sell_gifts Whether the bot can convert regular gifts owned by the business account
 *     to Telegram Stars.
 * @param bool $change_gift_settings Whether the bot can change the privacy settings pertaining to
 *     gifts for the business account.
 * @param bool $transfer_and_upgrade_gifts Whether the bot can transfer and upgrade gifts owned by
 *     the business account.
 * @param bool $transfer_stars Whether the bot can transfer Telegram Stars received by the business
 *     account to its own account, or use them to upgrade and transfer
 *     gifts.
 * @param bool $manage_stories Whether the bot can post, edit and delete stories on behalf of the
 *     business account.
 */
final readonly class BusinessBotRights implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessBotRights
{
    use ConstructorTrait;

    public const TL = 'businessBotRights';
    public const FLAG_TRUE = ['reply', 'read_messages', 'delete_sent_messages', 'delete_received_messages', 'edit_name', 'edit_bio', 'edit_profile_photo', 'edit_username', 'view_gifts', 'sell_gifts', 'change_gift_settings', 'transfer_and_upgrade_gifts', 'transfer_stars', 'manage_stories'];

    public function __construct(
        public bool $reply = false,
        public bool $read_messages = false,
        public bool $delete_sent_messages = false,
        public bool $delete_received_messages = false,
        public bool $edit_name = false,
        public bool $edit_bio = false,
        public bool $edit_profile_photo = false,
        public bool $edit_username = false,
        public bool $view_gifts = false,
        public bool $sell_gifts = false,
        public bool $change_gift_settings = false,
        public bool $transfer_and_upgrade_gifts = false,
        public bool $transfer_stars = false,
        public bool $manage_stories = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reply: (bool) ($data['reply'] ?? false),
            read_messages: (bool) ($data['read_messages'] ?? false),
            delete_sent_messages: (bool) ($data['delete_sent_messages'] ?? false),
            delete_received_messages: (bool) ($data['delete_received_messages'] ?? false),
            edit_name: (bool) ($data['edit_name'] ?? false),
            edit_bio: (bool) ($data['edit_bio'] ?? false),
            edit_profile_photo: (bool) ($data['edit_profile_photo'] ?? false),
            edit_username: (bool) ($data['edit_username'] ?? false),
            view_gifts: (bool) ($data['view_gifts'] ?? false),
            sell_gifts: (bool) ($data['sell_gifts'] ?? false),
            change_gift_settings: (bool) ($data['change_gift_settings'] ?? false),
            transfer_and_upgrade_gifts: (bool) ($data['transfer_and_upgrade_gifts'] ?? false),
            transfer_stars: (bool) ($data['transfer_stars'] ?? false),
            manage_stories: (bool) ($data['manage_stories'] ?? false),
        );
    }
}
