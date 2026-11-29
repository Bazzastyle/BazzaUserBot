<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Global privacy settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/globalPrivacySettings.html
 *
 * @param bool $archive_and_mute_new_noncontact_peers Whether to archive and mute new chats from
 *     non-contacts
 * @param bool $keep_archived_unmuted Whether unmuted chats will be kept in the Archive chat list
 *     when they get a new message.
 * @param bool $keep_archived_folders Whether unmuted chats that are always included or pinned in a
 *     [folder](https://core.telegram.org/api/folders), will be kept
 *     in the Archive chat list when they get a new message. Ignored
 *     if `keep_archived_unmuted` is set.
 * @param bool $hide_read_marks If this flag is set, the
 *     [inputPrivacyKeyStatusTimestamp](https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyKeyStatusTimestamp.html)
 *     key will also apply to the ability to use
 *     [messages.getOutboxReadDate](https://docs.madelineproto.xyz/API_docs/methods/messages.getOutboxReadDate.html)
 *     on messages sent to us. Meaning, users that cannot see *our* exact
 *     last online date due to the current value of the
 *     [inputPrivacyKeyStatusTimestamp](https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyKeyStatusTimestamp.html)
 *     key will receive a `403 USER_PRIVACY_RESTRICTED` error when invoking
 *     [messages.getOutboxReadDate](https://docs.madelineproto.xyz/API_docs/methods/messages.getOutboxReadDate.html)
 *     to fetch the exact read date of a message they sent to us. The
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html).`read_dates_private`
 *     flag will be set for users that have this flag enabled.
 * @param bool $new_noncontact_peers_require_premium See [here for more info on this flag
 *     »](https://core.telegram.org/api/privacy#require-premium-for-new-non-contact-users).
 * @param bool $display_gifts_button Enables or disables our
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html).`display_gifts_button`
 *     flag: if the
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html).`display_gifts_button`
 *     flag of both us and another user is set, a gift button should
 *     always be displayed in the text field in private chats with the
 *     other user: once clicked, the gift UI should be displayed,
 *     offering the user options to gift [Telegram Premium
 *     »](https://core.telegram.org/api/premium#gifting-telegram-premium)
 *     subscriptions or [Telegram Gifts
 *     »](https://core.telegram.org/api/gifts).
 * @param int|null $noncontact_peers_paid_stars If configured, specifies the number of
 *     [stars](https://core.telegram.org/api/stars) users
 *     must pay us to send us a message, see [here
 *     »](https://core.telegram.org/api/paid-messages) for
 *     more info on paid messages.
 * @param Type\DisallowedGiftsSettings|null $disallowed_gifts Disallows the reception of specific
 *     gift types.
 */
final readonly class GlobalPrivacySettings implements \Bazzastyle\BazzaUserBot\Tl\Type\GlobalPrivacySettings
{
    use ConstructorTrait;

    public const TL = 'globalPrivacySettings';
    public const FLAG_TRUE = ['archive_and_mute_new_noncontact_peers', 'keep_archived_unmuted', 'keep_archived_folders', 'hide_read_marks', 'new_noncontact_peers_require_premium', 'display_gifts_button'];

    public function __construct(
        public bool $archive_and_mute_new_noncontact_peers = false,
        public bool $keep_archived_unmuted = false,
        public bool $keep_archived_folders = false,
        public bool $hide_read_marks = false,
        public bool $new_noncontact_peers_require_premium = false,
        public bool $display_gifts_button = false,
        public ?int $noncontact_peers_paid_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DisallowedGiftsSettings $disallowed_gifts = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            archive_and_mute_new_noncontact_peers: (bool) ($data['archive_and_mute_new_noncontact_peers'] ?? false),
            keep_archived_unmuted: (bool) ($data['keep_archived_unmuted'] ?? false),
            keep_archived_folders: (bool) ($data['keep_archived_folders'] ?? false),
            hide_read_marks: (bool) ($data['hide_read_marks'] ?? false),
            new_noncontact_peers_require_premium: (bool) ($data['new_noncontact_peers_require_premium'] ?? false),
            display_gifts_button: (bool) ($data['display_gifts_button'] ?? false),
            noncontact_peers_paid_stars: isset($data['noncontact_peers_paid_stars']) ? (int) $data['noncontact_peers_paid_stars'] : null,
            disallowed_gifts: isset($data['disallowed_gifts']) ? Hydrator::object($data['disallowed_gifts'], \Bazzastyle\BazzaUserBot\Tl\Type\DisallowedGiftsSettings::class) : null,
        );
    }
}
