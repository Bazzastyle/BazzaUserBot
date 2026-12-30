<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "contacts" (layer 239), tipizzati. Wrapper di $api->contacts->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Contacts
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Get the telegram IDs of all contacts.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getContactIDs.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function getContactIDs(
        int|null $hash = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return (array) Hydrator::deep($this->mp->contacts->getContactIDs(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Use this method to obtain the online statuses of all contacts with an accessible Telegram
     *     account.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getStatuses.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\ContactStatus>
     */
    public function getStatuses(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->contacts->getStatuses(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ContactStatus::class);
    }

    /**
     * Returns the current user's contact list.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getContacts.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation). Note that the
     *     hash is computed [using the usual
     *     algorithm](https://core.telegram.org/api/offsets#hash-generation), passing
     *     to the algorithm first the previously returned
     *     [contacts.contacts](https://docs.madelineproto.xyz/API_docs/constructors/contacts.contacts.html).`saved_count`
     *     field, then max `100000` sorted user IDs from the contact list, including
     *     the ID of the currently logged in user if it is saved as a contact.
     *     Example: [tdlib
     *     implementation](https://github.com/tdlib/td/blob/63c7d0301825b78c30dc7307f1f1466be049eb79/td/telegram/UserManager.cpp#L5754).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\Contacts
     */
    public function getContacts(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Contacts
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->contacts->getContacts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Contacts::class);
    }

    /**
     * Imports contacts: saves a full list on the server, adds already registered contacts to the
     *     contact list, returns added contacts and their info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.importContacts.html
     *
     * @param list<Type\InputContact>|null $contacts List of contacts to import
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\ImportedContacts
     */
    public function importContacts(
        array|null $contacts = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ImportedContacts
    {
        $_args = [];
        if ($contacts !== null) {
            $_args['contacts'] = $contacts;
        }

        return Hydrator::object($this->mp->contacts->importContacts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ImportedContacts::class);
    }

    /**
     * Deletes several contacts from the list.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.deleteContacts.html
     *
     * @param list<Type\InputUser>|null $id User ID list
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteContacts(
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->contacts->deleteContacts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Delete contacts by phone number
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.deleteByPhones.html
     *
     * @param list<string>|null $phones Phone numbers
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteByPhones(
        array|null $phones = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($phones !== null) {
            $_args['phones'] = $phones;
        }

        return (bool) $this->mp->contacts->deleteByPhones(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Adds a peer to a blocklist, see [here »](https://core.telegram.org/api/block) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.block.html
     *
     * @param Type\InputPeer|int|string|array|object $id Peer
     * @param bool|null $my_stories_from Whether the peer should be added to the story blocklist; if not
     *     set, the peer will be added to the main blocklist, see [here
     *     »](https://core.telegram.org/api/block) for more info.
     * @param int|null $until_date
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function block(
        int|string|array|object $id,
        bool|null $my_stories_from = null,
        int|null $until_date = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($my_stories_from !== null) {
            $_args['my_stories_from'] = $my_stories_from;
        }
        if ($until_date !== null) {
            $_args['until_date'] = $until_date;
        }

        return (bool) $this->mp->contacts->block(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Deletes a peer from a blocklist, see [here »](https://core.telegram.org/api/block) for more
     *     info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.unblock.html
     *
     * @param Type\InputPeer|int|string|array|object $id Peer
     * @param bool|null $my_stories_from Whether the peer should be removed from the story blocklist; if
     *     not set, the peer will be removed from the main blocklist, see
     *     [here »](https://core.telegram.org/api/block) for more info.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function unblock(
        int|string|array|object $id,
        bool|null $my_stories_from = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($my_stories_from !== null) {
            $_args['my_stories_from'] = $my_stories_from;
        }

        return (bool) $this->mp->contacts->unblock(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Returns the list of blocked users.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getBlocked.html
     *
     * @param bool|null $my_stories_from Whether to fetch the story blocklist; if not set, will fetch
     *     the main blocklist. See [here
     *     »](https://core.telegram.org/api/block) for differences
     *     between the two.
     * @param int|null $offset The number of list elements to be skipped
     * @param int|null $limit The number of list elements to be returned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\Blocked
     */
    public function getBlocked(
        bool|null $my_stories_from = null,
        int|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Blocked
    {
        $_args = [];
        if ($my_stories_from !== null) {
            $_args['my_stories_from'] = $my_stories_from;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->contacts->getBlocked(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Blocked::class);
    }

    /**
     * Returns users found by username substring.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.search.html
     *
     * @param bool|null $broadcasts
     * @param bool|null $bots
     * @param string|null $q Target substring
     * @param int|null $limit Maximum number of users to be returned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\Found
     */
    public function search(
        bool|null $broadcasts = null,
        bool|null $bots = null,
        string|null $q = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Found
    {
        $_args = [];
        if ($broadcasts !== null) {
            $_args['broadcasts'] = $broadcasts;
        }
        if ($bots !== null) {
            $_args['bots'] = $bots;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->contacts->search(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Found::class);
    }

    /**
     * You cannot use this method directly, use the resolveUsername, getPwrChat, getInfo,
     *     getFullInfo methods instead (see https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.resolveUsername.html
     *
     * @param string|null $username @username to resolve
     * @param string|null $referer [Referrer ID from referral links
     *     »](https://core.telegram.org/api/links#referral-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\ResolvedPeer
     */
    public function resolveUsername(
        string|null $username = null,
        string|null $referer = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ResolvedPeer
    {
        $_args = [];
        if ($username !== null) {
            $_args['username'] = $username;
        }
        if ($referer !== null) {
            $_args['referer'] = $referer;
        }

        return Hydrator::object($this->mp->contacts->resolveUsername(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ResolvedPeer::class);
    }

    /**
     * Get most used peers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getTopPeers.html
     *
     * @param bool|null $correspondents Users we've chatted most frequently with
     * @param bool|null $bots_pm Most used bots
     * @param bool|null $bots_inline Most used inline bots
     * @param bool|null $phone_calls Most frequently called users
     * @param bool|null $forward_users Users to which the users often forwards messages to
     * @param bool|null $forward_chats Chats to which the users often forwards messages to
     * @param bool|null $groups Often-opened groups and supergroups
     * @param bool|null $channels Most frequently visited channels
     * @param bool|null $bots_app Most frequently used [Main Mini Bot
     *     Apps](https://core.telegram.org/api/bots/webapps#main-mini-apps).
     * @param bool|null $bots_guestchat
     * @param int|null $offset Offset for [pagination](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\TopPeers
     */
    public function getTopPeers(
        bool|null $correspondents = null,
        bool|null $bots_pm = null,
        bool|null $bots_inline = null,
        bool|null $phone_calls = null,
        bool|null $forward_users = null,
        bool|null $forward_chats = null,
        bool|null $groups = null,
        bool|null $channels = null,
        bool|null $bots_app = null,
        bool|null $bots_guestchat = null,
        int|null $offset = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\TopPeers
    {
        $_args = [];
        if ($correspondents !== null) {
            $_args['correspondents'] = $correspondents;
        }
        if ($bots_pm !== null) {
            $_args['bots_pm'] = $bots_pm;
        }
        if ($bots_inline !== null) {
            $_args['bots_inline'] = $bots_inline;
        }
        if ($phone_calls !== null) {
            $_args['phone_calls'] = $phone_calls;
        }
        if ($forward_users !== null) {
            $_args['forward_users'] = $forward_users;
        }
        if ($forward_chats !== null) {
            $_args['forward_chats'] = $forward_chats;
        }
        if ($groups !== null) {
            $_args['groups'] = $groups;
        }
        if ($channels !== null) {
            $_args['channels'] = $channels;
        }
        if ($bots_app !== null) {
            $_args['bots_app'] = $bots_app;
        }
        if ($bots_guestchat !== null) {
            $_args['bots_guestchat'] = $bots_guestchat;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->contacts->getTopPeers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\TopPeers::class);
    }

    /**
     * Reset [rating](https://core.telegram.org/api/top-rating) of top peer
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.resetTopPeerRating.html
     *
     * @param Type\TopPeerCategory|array $category Top peer category
     * @param Type\InputPeer|int|string|array|object $peer Peer whose rating should be reset
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetTopPeerRating(
        \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategory|array $category,
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['category' => $category, 'peer' => $peer];

        return (bool) $this->mp->contacts->resetTopPeerRating(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Removes all contacts without an associated Telegram account.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.resetSaved.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetSaved(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->contacts->resetSaved(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get all contacts, requires a [takeout session, see here » for more
     *     info](https://core.telegram.org/api/takeout).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getSaved.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\SavedContact>
     */
    public function getSaved(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->contacts->getSaved(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\SavedContact::class);
    }

    /**
     * Enable/disable [top peers](https://core.telegram.org/api/top-rating)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.toggleTopPeers.html
     *
     * @param bool|null $enabled Enable/disable
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleTopPeers(
        bool|null $enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return (bool) $this->mp->contacts->toggleTopPeers(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Add an existing telegram user as contact.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.addContact.html
     *
     * @param Type\InputUser|int|string|array|object $id Telegram ID of the other user
     * @param bool|null $add_phone_privacy_exception Allow the other user to see our phone number?
     * @param string|null $first_name First name
     * @param string|null $last_name Last name
     * @param string|null $phone User's phone number, may be omitted to simply add the user to the
     *     contact list, without a phone number.
     * @param Type\TextWithEntities|array|null $note
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function addContact(
        int|string|array|object $id,
        bool|null $add_phone_privacy_exception = null,
        string|null $first_name = null,
        string|null $last_name = null,
        string|null $phone = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array|null $note = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['id' => $id];
        if ($add_phone_privacy_exception !== null) {
            $_args['add_phone_privacy_exception'] = $add_phone_privacy_exception;
        }
        if ($first_name !== null) {
            $_args['first_name'] = $first_name;
        }
        if ($last_name !== null) {
            $_args['last_name'] = $last_name;
        }
        if ($phone !== null) {
            $_args['phone'] = $phone;
        }
        if ($note !== null) {
            $_args['note'] = $note;
        }

        return Hydrator::object($this->mp->contacts->addContact(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * If the [add contact action bar is
     *     active](https://core.telegram.org/api/action-bar#add-contact), add that user as contact
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.acceptContact.html
     *
     * @param Type\InputUser|int|string|array|object $id The user to add as contact
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function acceptContact(
        int|string|array|object $id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['id' => $id];

        return Hydrator::object($this->mp->contacts->acceptContact(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get users and geochats near you, see [here »](https://core.telegram.org/api/nearby) for more
     *     info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getLocated.html
     *
     * @param Type\InputGeoPoint|array $geo_point Geolocation
     * @param bool|null $background While the geolocation of the current user is public, clients should
     *     update it in the background every half-an-hour or so, while setting
     *     this flag. Do this only if the new location is more than 1 KM away
     *     from the previous one, or if the previous location is unknown.
     * @param int|null $self_expires If set, the geolocation of the current user will be public for the
     *     specified number of seconds; pass 0x7fffffff to disable expiry, 0
     *     to make the current geolocation private; if the flag isn't set, no
     *     changes will be applied.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getLocated(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint|array $geo_point,
        bool|null $background = null,
        int|null $self_expires = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['geo_point' => $geo_point];
        if ($background !== null) {
            $_args['background'] = $background;
        }
        if ($self_expires !== null) {
            $_args['self_expires'] = $self_expires;
        }

        return Hydrator::object($this->mp->contacts->getLocated(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Stop getting notifications about [discussion
     *     replies](https://core.telegram.org/api/discussion) of a certain user in `@replies`
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.blockFromReplies.html
     *
     * @param bool|null $delete_message Whether to delete the specified message as well
     * @param bool|null $delete_history Whether to delete all `@replies` messages from this user as well
     * @param bool|null $report_spam Whether to also report this user for spam
     * @param int|null $msg_id ID of the message in the
     *     [@replies](https://core.telegram.org/api/discussion#replies) chat
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function blockFromReplies(
        bool|null $delete_message = null,
        bool|null $delete_history = null,
        bool|null $report_spam = null,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($delete_message !== null) {
            $_args['delete_message'] = $delete_message;
        }
        if ($delete_history !== null) {
            $_args['delete_history'] = $delete_history;
        }
        if ($report_spam !== null) {
            $_args['report_spam'] = $report_spam;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->contacts->blockFromReplies(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Resolve a phone number to get user info, if their privacy settings allow it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.resolvePhone.html
     *
     * @param string|null $phone Phone number in international format, possibly obtained from a [phone
     *     number deep
     *     link](https://core.telegram.org/api/links#phone-number-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\ResolvedPeer
     */
    public function resolvePhone(
        string|null $phone = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ResolvedPeer
    {
        $_args = [];
        if ($phone !== null) {
            $_args['phone'] = $phone;
        }

        return Hydrator::object($this->mp->contacts->resolvePhone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ResolvedPeer::class);
    }

    /**
     * Generates a [temporary profile
     *     link](https://core.telegram.org/api/links#temporary-profile-links) for the currently
     *     logged-in user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.exportContactToken.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ExportedContactToken
     */
    public function exportContactToken(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ExportedContactToken
    {
        $_args = [];

        return Hydrator::object($this->mp->contacts->exportContactToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ExportedContactToken::class);
    }

    /**
     * Obtain user info from a [temporary profile
     *     link](https://core.telegram.org/api/links#temporary-profile-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.importContactToken.html
     *
     * @param string|null $token The token extracted from the [temporary profile
     *     link](https://core.telegram.org/api/links#temporary-profile-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function importContactToken(
        string|null $token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = [];
        if ($token !== null) {
            $_args['token'] = $token;
        }

        return Hydrator::object($this->mp->contacts->importContactToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * Edit the [close friends list, see here »](https://core.telegram.org/api/privacy) for more
     *     info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.editCloseFriends.html
     *
     * @param list<int>|null $id Full list of user IDs of close friends, see
     *     [here](https://core.telegram.org/api/privacy) for more info.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editCloseFriends(
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->contacts->editCloseFriends(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Replace the contents of an entire [blocklist, see here for more info
     *     »](https://core.telegram.org/api/block).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.setBlocked.html
     *
     * @param bool|null $my_stories_from Whether to edit the story blocklist; if not set, will edit the
     *     main blocklist. See [here
     *     »](https://core.telegram.org/api/block) for differences
     *     between the two.
     * @param list<Type\InputPeer>|null $id Full content of the blocklist.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBlocked(
        bool|null $my_stories_from = null,
        array|null $id = null,
        int|null $limit = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($my_stories_from !== null) {
            $_args['my_stories_from'] = $my_stories_from;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return (bool) $this->mp->contacts->setBlocked(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch all users with birthdays that fall within +1/-1 days, relative to the current day: this
     *     method should be invoked by clients every 6-8 hours, and if the result is non-empty, it
     *     should be used to appropriately update locally cached birthday information in
     *     [user](https://docs.madelineproto.xyz/API_docs/constructors/user.html).`birthday`.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getBirthdays.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\ContactBirthdays
     */
    public function getBirthdays(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ContactBirthdays
    {
        $_args = [];

        return Hydrator::object($this->mp->contacts->getBirthdays(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ContactBirthdays::class);
    }

    /**
     * Obtain a list of sponsored peer search results for a given query
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.getSponsoredPeers.html
     *
     * @param string|null $q The query
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Contacts\SponsoredPeers
     */
    public function getSponsoredPeers(
        string|null $q = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\SponsoredPeers
    {
        $_args = [];
        if ($q !== null) {
            $_args['q'] = $q;
        }

        return Hydrator::object($this->mp->contacts->getSponsoredPeers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\SponsoredPeers::class);
    }

    /**
     * contacts.updateContactNote parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.updateContactNote.html
     *
     * @param Type\InputUser|int|string|array|object $id
     * @param Type\TextWithEntities|array $note
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateContactNote(
        int|string|array|object $id,
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array $note,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id, 'note' => $note];

        return (bool) $this->mp->contacts->updateContactNote(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * contacts.exportNoPaidMessagesToken parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.exportNoPaidMessagesToken.html
     *
     * @param bool|null $revoke
     * @param bool|null $temporary
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ExportedNoPaidMessagesToken
     */
    public function exportNoPaidMessagesToken(
        bool|null $revoke = null,
        bool|null $temporary = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ExportedNoPaidMessagesToken
    {
        $_args = [];
        if ($revoke !== null) {
            $_args['revoke'] = $revoke;
        }
        if ($temporary !== null) {
            $_args['temporary'] = $temporary;
        }

        return Hydrator::object($this->mp->contacts->exportNoPaidMessagesToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ExportedNoPaidMessagesToken::class);
    }

    /**
     * contacts.importNoPaidMessagesToken parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/contacts.importNoPaidMessagesToken.html
     *
     * @param Type\InputUser|int|string|array|object $user_id
     * @param string|null $token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function importNoPaidMessagesToken(
        int|string|array|object $user_id,
        string|null $token = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = ['user_id' => $user_id];
        if ($token !== null) {
            $_args['token'] = $token;
        }

        return Hydrator::object($this->mp->contacts->importNoPaidMessagesToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }
}
