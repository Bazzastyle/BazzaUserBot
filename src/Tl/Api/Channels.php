<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "channels" (layer 239), tipizzati. Wrapper di $api->channels->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Channels
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Mark [channel/supergroup](https://core.telegram.org/api/channel) history as read
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.readHistory.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Channel/supergroup](https://core.telegram.org/api/channel)
     * @param int|null $max_id ID of message up to which messages should be marked as read
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function readHistory(
        int|string|array|object $channel,
        int|null $max_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }

        return (bool) $this->mp->channels->readHistory(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete messages in a [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.deleteMessages.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Channel/supergroup](https://core.telegram.org/api/channel)
     * @param list<int>|null $id IDs of messages to delete
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedMessages
     */
    public function deleteMessages(
        int|string|array|object $channel,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages
    {
        $_args = ['channel' => $channel];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->channels->deleteMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages::class);
    }

    /**
     * Reports some messages from a user in a supergroup as spam; requires administrator rights in
     *     the supergroup
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.reportSpam.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup
     * @param Type\InputPeer|int|string|array|object $participant Participant whose messages should be
     *     reported
     * @param list<int>|null $id IDs of spam messages
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportSpam(
        int|string|array|object $channel,
        int|string|array|object $participant,
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel, 'participant' => $participant];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->channels->reportSpam(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get [channel/supergroup](https://core.telegram.org/api/channel) messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getMessages.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup
     * @param list<Type\InputMessage>|null $id IDs of messages to get
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getMessages(
        int|string|array|object $channel,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['channel' => $channel];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->channels->getMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Get the participants of a [supergroup/channel](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getParticipants.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel
     * @param Type\ChannelParticipantsFilter|array $filter Which participant types to fetch
     * @param int|null $offset [Offset](https://core.telegram.org/api/offsets)
     * @param int|null $limit [Limit](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Channels\ChannelParticipants
     */
    public function getParticipants(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipantsFilter|array $filter,
        int|null $offset = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipants
    {
        $_args = ['channel' => $channel, 'filter' => $filter];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->channels->getParticipants(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipants::class);
    }

    /**
     * Get info about a [channel/supergroup](https://core.telegram.org/api/channel) participant
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getParticipant.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup
     * @param Type\InputPeer|int|string|array|object $participant Participant to get info about
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Channels\ChannelParticipant
     */
    public function getParticipant(
        int|string|array|object $channel,
        int|string|array|object $participant,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipant
    {
        $_args = ['channel' => $channel, 'participant' => $participant];

        return Hydrator::object($this->mp->channels->getParticipant(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Channels\ChannelParticipant::class);
    }

    /**
     * You cannot use this method directly, use the getPwrChat, getInfo, getFullInfo methods instead
     *     (see https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getChannels.html
     *
     * @param list<Type\InputChannel>|null $id IDs of channels/supergroups to get info about
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getChannels(
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->channels->getChannels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * You cannot use this method directly, use the getPwrChat, getInfo, getFullInfo methods instead
     *     (see https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getFullChannel.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The
     *     [channel](https://core.telegram.org/api/channel#channels),
     *     [supergroup](https://core.telegram.org/api/channel#supergroups)
     *     or
     *     [gigagroup](https://core.telegram.org/api/channel#gigagroups)
     *     to get info about
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ChatFull
     */
    public function getFullChannel(
        int|string|array|object $channel,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatFull
    {
        $_args = ['channel' => $channel];

        return Hydrator::object($this->mp->channels->getFullChannel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatFull::class);
    }

    /**
     * Create a [supergroup/channel](https://core.telegram.org/api/channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.createChannel.html
     *
     * @param bool|null $broadcast Whether to create a [channel](https://core.telegram.org/api/channel)
     * @param bool|null $megagroup Whether to create a
     *     [supergroup](https://core.telegram.org/api/channel)
     * @param bool|null $for_import Whether the supergroup is being created to import messages from a
     *     foreign chat service using
     *     [messages.initHistoryImport](https://docs.madelineproto.xyz/API_docs/methods/messages.initHistoryImport.html)
     * @param bool|null $forum Whether to create a [forum](https://core.telegram.org/api/forum)
     * @param string|null $title Channel title
     * @param string|null $about Channel description
     * @param Type\InputGeoPoint|array|null $geo_point Geogroup location, see [here
     *     »](https://core.telegram.org/api/nearby) for
     *     more info on geogroups.
     * @param string|null $address Geogroup address, see [here »](https://core.telegram.org/api/nearby)
     *     for more info on geogroups.
     * @param int|null $ttl_period Time-to-live of all messages that will be sent in the supergroup:
     *     once message.date+message.ttl_period === time(), the message will be
     *     deleted on the server, and must be deleted locally as well. You can
     *     use
     *     [messages.setDefaultHistoryTTL](https://docs.madelineproto.xyz/API_docs/methods/messages.setDefaultHistoryTTL.html)
     *     to edit this value later.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function createChannel(
        bool|null $broadcast = null,
        bool|null $megagroup = null,
        bool|null $for_import = null,
        bool|null $forum = null,
        string|null $title = null,
        string|null $about = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint|array|null $geo_point = null,
        string|null $address = null,
        int|null $ttl_period = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($broadcast !== null) {
            $_args['broadcast'] = $broadcast;
        }
        if ($megagroup !== null) {
            $_args['megagroup'] = $megagroup;
        }
        if ($for_import !== null) {
            $_args['for_import'] = $for_import;
        }
        if ($forum !== null) {
            $_args['forum'] = $forum;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($about !== null) {
            $_args['about'] = $about;
        }
        if ($geo_point !== null) {
            $_args['geo_point'] = $geo_point;
        }
        if ($address !== null) {
            $_args['address'] = $address;
        }
        if ($ttl_period !== null) {
            $_args['ttl_period'] = $ttl_period;
        }

        return Hydrator::object($this->mp->channels->createChannel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Modify the admin rights of a user in a
     *     [supergroup/channel](https://core.telegram.org/api/channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.editAdmin.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The
     *     [supergroup/channel](https://core.telegram.org/api/channel).
     * @param Type\InputUser|int|string|array|object $user_id The ID of the user whose admin rights
     *     should be modified
     * @param Type\ChatAdminRights|array $admin_rights The admin rights
     * @param string|null $rank Indicates the role (rank) of the admin in the group: just an arbitrary
     *     string
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editAdmin(
        int|string|array|object $channel,
        int|string|array|object $user_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights|array $admin_rights,
        string|null $rank = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel, 'user_id' => $user_id, 'admin_rights' => $admin_rights];
        if ($rank !== null) {
            $_args['rank'] = $rank;
        }

        return Hydrator::object($this->mp->channels->editAdmin(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Edit the name of a [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.editTitle.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup
     * @param string|null $title New name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editTitle(
        int|string|array|object $channel,
        string|null $title = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return Hydrator::object($this->mp->channels->editTitle(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Change the photo of a [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.editPhoto.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup whose photo should
     *     be edited
     * @param Type\InputChatPhoto|array $photo New photo
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editPhoto(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatPhoto|array $photo,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel, 'photo' => $photo];

        return Hydrator::object($this->mp->channels->editPhoto(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Check if a username is free and can be assigned to a channel/supergroup
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.checkUsername.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The
     *     [channel/supergroup](https://core.telegram.org/api/channel)
     *     that will assigned the specified
     *     username
     * @param string|null $username The username to check
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkUsername(
        int|string|array|object $channel,
        string|null $username = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return (bool) $this->mp->channels->checkUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Change or remove the username of a supergroup/channel
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.updateUsername.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel
     * @param string|null $username New username, pass an empty string to remove the username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateUsername(
        int|string|array|object $channel,
        string|null $username = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return (bool) $this->mp->channels->updateUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Join a channel/supergroup
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.joinChannel.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup to join
     * @param bool|null $for_news
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ChatInviteJoinResult
     */
    public function joinChannel(
        int|string|array|object $channel,
        bool|null $for_news = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteJoinResult
    {
        $_args = ['channel' => $channel];
        if ($for_news !== null) {
            $_args['for_news'] = $for_news;
        }

        return Hydrator::object($this->mp->channels->joinChannel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteJoinResult::class);
    }

    /**
     * Leave a [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.leaveChannel.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Channel/supergroup](https://core.telegram.org/api/channel)
     *     to leave
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function leaveChannel(
        int|string|array|object $channel,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];

        return Hydrator::object($this->mp->channels->leaveChannel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Invite users to a channel/supergroup
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.inviteToChannel.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup
     * @param list<Type\InputUser>|null $users Users to invite
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\InvitedUsers
     */
    public function inviteToChannel(
        int|string|array|object $channel,
        array|null $users = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers
    {
        $_args = ['channel' => $channel];
        if ($users !== null) {
            $_args['users'] = $users;
        }

        return Hydrator::object($this->mp->channels->inviteToChannel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers::class);
    }

    /**
     * Delete a [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.deleteChannel.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Channel/supergroup](https://core.telegram.org/api/channel)
     *     to delete
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteChannel(
        int|string|array|object $channel,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];

        return Hydrator::object($this->mp->channels->deleteChannel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get link and embed info of a message in a
     *     [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.exportMessageLink.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel
     * @param bool|null $grouped Whether to include other grouped media (for albums)
     * @param bool|null $thread Whether to also include a thread ID, if available, inside of the link
     * @param int|null $id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ExportedMessageLink
     */
    public function exportMessageLink(
        int|string|array|object $channel,
        bool|null $grouped = null,
        bool|null $thread = null,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ExportedMessageLink
    {
        $_args = ['channel' => $channel];
        if ($grouped !== null) {
            $_args['grouped'] = $grouped;
        }
        if ($thread !== null) {
            $_args['thread'] = $thread;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->channels->exportMessageLink(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ExportedMessageLink::class);
    }

    /**
     * Enable/disable message signatures in channels
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleSignatures.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel
     * @param bool|null $signatures_enabled If set, enables message signatures.
     * @param bool|null $profiles_enabled If set, messages from channel admins will link to their
     *     profiles, just like for group messages: can only be set if the
     *     `signatures_enabled` flag is set.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleSignatures(
        int|string|array|object $channel,
        bool|null $signatures_enabled = null,
        bool|null $profiles_enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($signatures_enabled !== null) {
            $_args['signatures_enabled'] = $signatures_enabled;
        }
        if ($profiles_enabled !== null) {
            $_args['profiles_enabled'] = $profiles_enabled;
        }

        return Hydrator::object($this->mp->channels->toggleSignatures(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get [channels/supergroups/geogroups](https://core.telegram.org/api/channel) we're admin in.
     *     Usually called when the user exceeds the
     *     [limit](https://docs.madelineproto.xyz/API_docs/constructors/config.html) for owned public
     *     [channels/supergroups/geogroups](https://core.telegram.org/api/channel), and the user is
     *     given the choice to remove one of his channels/supergroups/geogroups.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getAdminedPublicChannels.html
     *
     * @param bool|null $by_location Get geogroups
     * @param bool|null $check_limit If set and the user has reached the limit of owned public
     *     [channels/supergroups/geogroups](https://core.telegram.org/api/channel),
     *     instead of returning the channel list one of the specified
     *     [errors](#possible-errors) will be returned. Useful to check if a
     *     new public channel can indeed be created, even before asking the
     *     user to enter a channel username to use in
     *     [channels.checkUsername](https://docs.madelineproto.xyz/API_docs/methods/channels.checkUsername.html)/[channels.updateUsername](https://docs.madelineproto.xyz/API_docs/methods/channels.updateUsername.html).
     * @param bool|null $for_personal Set this flag to only fetch the full list of channels that may be
     *     passed to
     *     [account.updatePersonalChannel](https://docs.madelineproto.xyz/API_docs/methods/account.updatePersonalChannel.html)
     *     to [display them on our profile
     *     page](https://core.telegram.org/api/profile#personal-channel).
     * @param bool|null $for_community_peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getAdminedPublicChannels(
        bool|null $by_location = null,
        bool|null $check_limit = null,
        bool|null $for_personal = null,
        bool|null $for_community_peer = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];
        if ($by_location !== null) {
            $_args['by_location'] = $by_location;
        }
        if ($check_limit !== null) {
            $_args['check_limit'] = $check_limit;
        }
        if ($for_personal !== null) {
            $_args['for_personal'] = $for_personal;
        }
        if ($for_community_peer !== null) {
            $_args['for_community_peer'] = $for_community_peer;
        }

        return Hydrator::object($this->mp->channels->getAdminedPublicChannels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * Ban/unban/kick a user in a [supergroup/channel](https://core.telegram.org/api/channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.editBanned.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The
     *     [supergroup/channel](https://core.telegram.org/api/channel).
     * @param Type\InputPeer|int|string|array|object $participant Participant to ban
     * @param Type\ChatBannedRights|array $banned_rights The banned rights
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editBanned(
        int|string|array|object $channel,
        int|string|array|object $participant,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights|array $banned_rights,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel, 'participant' => $participant, 'banned_rights' => $banned_rights];

        return Hydrator::object($this->mp->channels->editBanned(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get the admin log of a [channel/supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getAdminLog.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel
     * @param string|null $q Search query, can be empty
     * @param Type\ChannelAdminLogEventsFilter|array|null $events_filter Event filter
     * @param list<Type\InputUser>|null $admins Only show events from these admins
     * @param int|null $max_id Maximum ID of message to return (see
     *     [pagination](https://core.telegram.org/api/offsets))
     * @param int|null $min_id Minimum ID of message to return (see
     *     [pagination](https://core.telegram.org/api/offsets))
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Channels\AdminLogResults
     */
    public function getAdminLog(
        int|string|array|object $channel,
        string|null $q = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventsFilter|array|null $events_filter = null,
        array|null $admins = null,
        int|null $max_id = null,
        int|null $min_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Channels\AdminLogResults
    {
        $_args = ['channel' => $channel];
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($events_filter !== null) {
            $_args['events_filter'] = $events_filter;
        }
        if ($admins !== null) {
            $_args['admins'] = $admins;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->channels->getAdminLog(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Channels\AdminLogResults::class);
    }

    /**
     * Associate a stickerset to the supergroup
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.setStickers.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup
     * @param Type\InputStickerSet|array $stickerset The stickerset to associate
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setStickers(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel, 'stickerset' => $stickerset];

        return (bool) $this->mp->channels->setStickers(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Mark [channel/supergroup](https://core.telegram.org/api/channel) message contents as read,
     *     emitting an
     *     [updateChannelReadMessagesContents](https://docs.madelineproto.xyz/API_docs/constructors/updateChannelReadMessagesContents.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.readMessageContents.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Channel/supergroup](https://core.telegram.org/api/channel)
     * @param list<int>|null $id IDs of messages whose contents should be marked as read
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function readMessageContents(
        int|string|array|object $channel,
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->channels->readMessageContents(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete the history of a [supergroup](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.deleteHistory.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Supergroup](https://core.telegram.org/api/channel)
     *     whose history must be deleted
     * @param bool|null $for_everyone Whether the history should be deleted for everyone
     * @param int|null $max_id ID of message **up to which** the history must be deleted
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteHistory(
        int|string|array|object $channel,
        bool|null $for_everyone = null,
        int|null $max_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($for_everyone !== null) {
            $_args['for_everyone'] = $for_everyone;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }

        return Hydrator::object($this->mp->channels->deleteHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Hide/unhide message history for new channel/supergroup users
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.togglePreHistoryHidden.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel/supergroup
     * @param bool|null $enabled Hide/unhide
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function togglePreHistoryHidden(
        int|string|array|object $channel,
        bool|null $enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return Hydrator::object($this->mp->channels->togglePreHistoryHidden(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get a list of [channels/supergroups](https://core.telegram.org/api/channel) we left, requires
     *     a [takeout session, see here » for more info](https://core.telegram.org/api/takeout).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getLeftChannels.html
     *
     * @param int|null $offset Offset for [pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getLeftChannels(
        int|null $offset = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }

        return Hydrator::object($this->mp->channels->getLeftChannels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * Get all groups that can be used as [discussion
     *     groups](https://core.telegram.org/api/discussion).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getGroupsForDiscussion.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getGroupsForDiscussion(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];

        return Hydrator::object($this->mp->channels->getGroupsForDiscussion(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * Associate a group to a channel as [discussion
     *     group](https://core.telegram.org/api/discussion) for that channel
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.setDiscussionGroup.html
     *
     * @param Type\InputChannel|int|string|array|object $broadcast Channel
     * @param Type\InputChannel|int|string|array|object $group [Discussion
     *     group](https://core.telegram.org/api/discussion)
     *     to associate to the channel
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setDiscussionGroup(
        int|string|array|object $broadcast,
        int|string|array|object $group,
        array $_extra = [],
    ): bool
    {
        $_args = ['broadcast' => $broadcast, 'group' => $group];

        return (bool) $this->mp->channels->setDiscussionGroup(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Edit location of geogroup, see [here »](https://core.telegram.org/api/nearby) for more info
     *     on geogroups.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.editLocation.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Geogroup](https://core.telegram.org/api/channel)
     * @param Type\InputGeoPoint|array $geo_point New geolocation
     * @param string|null $address Address string
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editLocation(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint|array $geo_point,
        string|null $address = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel, 'geo_point' => $geo_point];
        if ($address !== null) {
            $_args['address'] = $address;
        }

        return (bool) $this->mp->channels->editLocation(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Toggle supergroup slow mode: if enabled, users will only be able to send one message every
     *     `seconds` seconds
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleSlowMode.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The
     *     [supergroup](https://core.telegram.org/api/channel)
     * @param int|null $seconds Users will only be able to send one message every `seconds` seconds, `0`
     *     to disable the limitation
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleSlowMode(
        int|string|array|object $channel,
        int|null $seconds = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($seconds !== null) {
            $_args['seconds'] = $seconds;
        }

        return Hydrator::object($this->mp->channels->toggleSlowMode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get inactive channels and supergroups
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getInactiveChannels.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\InactiveChats
     */
    public function getInactiveChannels(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InactiveChats
    {
        $_args = [];

        return Hydrator::object($this->mp->channels->getInactiveChannels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InactiveChats::class);
    }

    /**
     * Convert a [supergroup](https://core.telegram.org/api/channel) to a
     *     [gigagroup](https://core.telegram.org/api/channel), when requested by [channel
     *     suggestions](https://core.telegram.org/api/config#channel-suggestions).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.convertToGigagroup.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The
     *     [supergroup](https://core.telegram.org/api/channel)
     *     to convert
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function convertToGigagroup(
        int|string|array|object $channel,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];

        return Hydrator::object($this->mp->channels->convertToGigagroup(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtains a list of peers that can be used to send messages in a specific group
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getSendAs.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The group where we intend to send messages
     * @param bool|null $for_paid_reactions If set, fetches the list of peers that can be used to send
     *     [paid
     *     reactions](https://core.telegram.org/api/reactions#paid-reactions)
     *     to messages of a specific peer.
     * @param bool|null $for_live_stories
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Channels\SendAsPeers
     */
    public function getSendAs(
        int|string|array|object $peer,
        bool|null $for_paid_reactions = null,
        bool|null $for_live_stories = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SendAsPeers
    {
        $_args = ['peer' => $peer];
        if ($for_paid_reactions !== null) {
            $_args['for_paid_reactions'] = $for_paid_reactions;
        }
        if ($for_live_stories !== null) {
            $_args['for_live_stories'] = $for_live_stories;
        }

        return Hydrator::object($this->mp->channels->getSendAs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SendAsPeers::class);
    }

    /**
     * Delete all messages sent by a specific participant of a given supergroup
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.deleteParticipantHistory.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup
     * @param Type\InputPeer|int|string|array|object $participant The participant whose messages should
     *     be deleted
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function deleteParticipantHistory(
        int|string|array|object $channel,
        int|string|array|object $participant,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['channel' => $channel, 'participant' => $participant];

        return Hydrator::object($this->mp->channels->deleteParticipantHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * Set whether all users [should join a discussion group in order to comment on a post
     *     »](https://core.telegram.org/api/discussion#requiring-users-to-join-the-group)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleJoinToSend.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Discussion group
     * @param bool|null $enabled Toggle
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleJoinToSend(
        int|string|array|object $channel,
        bool|null $enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return Hydrator::object($this->mp->channels->toggleJoinToSend(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Set whether all users should [request admin approval to join the group
     *     »](https://core.telegram.org/api/invites#join-requests).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleJoinRequest.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Group
     * @param bool|null $apply_to_invites
     * @param bool|null $enabled Toggle
     * @param Type\InputUser|int|string|array|object|null $guard_bot
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleJoinRequest(
        int|string|array|object $channel,
        bool|null $apply_to_invites = null,
        bool|null $enabled = null,
        int|string|array|object|null $guard_bot = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($apply_to_invites !== null) {
            $_args['apply_to_invites'] = $apply_to_invites;
        }
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }
        if ($guard_bot !== null) {
            $_args['guard_bot'] = $guard_bot;
        }

        return Hydrator::object($this->mp->channels->toggleJoinRequest(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Reorder active usernames
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.reorderUsernames.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The supergroup or channel
     * @param list<string>|null $order The new order for active usernames. All active usernames must be
     *     specified.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderUsernames(
        int|string|array|object $channel,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->channels->reorderUsernames(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Activate or deactivate a purchased [fragment.com](https://fragment.com) username associated
     *     to a [supergroup or channel](https://core.telegram.org/api/channel) we own.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleUsername.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Supergroup or
     *     channel](https://core.telegram.org/api/channel)
     * @param string|null $username Username
     * @param bool|null $active Whether to activate or deactivate the username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleUsername(
        int|string|array|object $channel,
        string|null $username = null,
        bool|null $active = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($username !== null) {
            $_args['username'] = $username;
        }
        if ($active !== null) {
            $_args['active'] = $active;
        }

        return (bool) $this->mp->channels->toggleUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Disable all purchased usernames of a supergroup or channel
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.deactivateAllUsernames.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup or channel
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deactivateAllUsernames(
        int|string|array|object $channel,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];

        return (bool) $this->mp->channels->deactivateAllUsernames(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Enable or disable [forum functionality](https://core.telegram.org/api/forum) in a supergroup.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleForum.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup ID
     * @param bool|null $enabled Enable or disable forum functionality
     * @param bool|null $tabs If true enables the tabbed forum UI, otherwise enables the list-based
     *     forum UI.
     * @param bool|null $sidebar
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleForum(
        int|string|array|object $channel,
        bool|null $enabled = null,
        bool|null $tabs = null,
        bool|null $sidebar = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }
        if ($tabs !== null) {
            $_args['tabs'] = $tabs;
        }
        if ($sidebar !== null) {
            $_args['sidebar'] = $sidebar;
        }

        return Hydrator::object($this->mp->channels->toggleForum(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Enable or disable the [native antispam system](https://core.telegram.org/api/antispam).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleAntiSpam.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup ID. The specified supergroup
     *     must have at least
     *     `telegram_antispam_group_size_min`
     *     members to enable antispam
     *     functionality, as specified by the
     *     [client configuration
     *     parameters](https://core.telegram.org/api/config#client-configuration).
     * @param bool|null $enabled Enable or disable the native antispam system.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleAntiSpam(
        int|string|array|object $channel,
        bool|null $enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return Hydrator::object($this->mp->channels->toggleAntiSpam(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Report a [native antispam](https://core.telegram.org/api/antispam) false positive
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.reportAntiSpamFalsePositive.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup ID
     * @param int|null $msg_id Message ID that was mistakenly deleted by the [native
     *     antispam](https://core.telegram.org/api/antispam) system, taken from the
     *     [admin log](https://core.telegram.org/api/recent-actions)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportAntiSpamFalsePositive(
        int|string|array|object $channel,
        int|null $msg_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return (bool) $this->mp->channels->reportAntiSpamFalsePositive(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Hide or display the participants list in a
     *     [supergroup](https://core.telegram.org/api/channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleParticipantsHidden.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Supergroup ID
     * @param bool|null $enabled If true, will hide the participants list; otherwise will unhide it.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleParticipantsHidden(
        int|string|array|object $channel,
        bool|null $enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return Hydrator::object($this->mp->channels->toggleParticipantsHidden(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Update the [accent color and background custom emoji
     *     »](https://core.telegram.org/api/colors) of a channel.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.updateColor.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel whose accent color should be
     *     changed.
     * @param bool|null $for_profile Whether to change the accent color emoji pattern of the profile
     *     page; otherwise, the accent color and emoji pattern of messages
     *     will be changed. Channels can change both message and profile
     *     palettes; supergroups can only change the profile palette, of
     *     course after reaching the [appropriate boost
     *     level](https://core.telegram.org/api/colors).
     * @param int|null $color [ID of the accent color palette »](https://core.telegram.org/api/colors)
     *     to use (not RGB24, see [here »](https://core.telegram.org/api/colors) for
     *     more info); if not set, the default palette is used.
     * @param int|null $background_emoji_id Custom emoji ID used in the accent color pattern.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updateColor(
        int|string|array|object $channel,
        bool|null $for_profile = null,
        int|null $color = null,
        int|null $background_emoji_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($for_profile !== null) {
            $_args['for_profile'] = $for_profile;
        }
        if ($color !== null) {
            $_args['color'] = $color;
        }
        if ($background_emoji_id !== null) {
            $_args['background_emoji_id'] = $background_emoji_id;
        }

        return Hydrator::object($this->mp->channels->updateColor(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Users may also choose to display messages from all topics of a
     *     [forum](https://core.telegram.org/api/forum) as if they were sent to a normal group, using a
     *     'View as messages' setting in the local client: this setting only affects the current
     *     account, and is synced to other logged in sessions using this method.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleViewForumAsMessages.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The forum
     * @param bool|null $enabled The new value of the `view_forum_as_messages` flag.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleViewForumAsMessages(
        int|string|array|object $channel,
        bool|null $enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return Hydrator::object($this->mp->channels->toggleViewForumAsMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtain a list of similarly themed public channels, selected based on similarities in their
     *     **subscriber bases**.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getChannelRecommendations.html
     *
     * @param Type\InputChannel|int|string|array|object|null $channel The method will return channels
     *     related to the passed `channel`.
     *     If not set, the method will
     *     returns channels related to
     *     channels the user has joined.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getChannelRecommendations(
        int|string|array|object|null $channel = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];
        if ($channel !== null) {
            $_args['channel'] = $channel;
        }

        return Hydrator::object($this->mp->channels->getChannelRecommendations(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * Set an [emoji status](https://core.telegram.org/api/emoji-status) for a channel or
     *     supergroup.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.updateEmojiStatus.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel/supergroup, must have at
     *     least
     *     [channel_emoji_status_level_min](https://core.telegram.org/api/config#channel-emoji-status-level-min)/[group_emoji_status_level_min](https://core.telegram.org/api/config#group-emoji-status-level-min)
     *     boosts.
     * @param Type\EmojiStatus|array $emoji_status [Emoji
     *     status](https://core.telegram.org/api/emoji-status)
     *     to set
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updateEmojiStatus(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus|array $emoji_status,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel, 'emoji_status' => $emoji_status];

        return Hydrator::object($this->mp->channels->updateEmojiStatus(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Admins with [ban_users admin rights
     *     »](https://docs.madelineproto.xyz/API_docs/constructors/chatAdminRights.html) may allow
     *     users that apply a certain number of [booosts »](https://core.telegram.org/api/boost) to the
     *     group to bypass [slow mode
     *     »](https://docs.madelineproto.xyz/API_docs/methods/channels.toggleSlowMode.html) and [other
     *     »](https://core.telegram.org/api/rights#default-rights) supergroup restrictions, see [here
     *     »](https://core.telegram.org/api/boost#bypass-slowmode-and-chat-restrictions) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.setBoostsToUnblockRestrictions.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The supergroup.
     * @param int|null $boosts The number of required boosts (1-8, 0 to disable).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setBoostsToUnblockRestrictions(
        int|string|array|object $channel,
        int|null $boosts = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($boosts !== null) {
            $_args['boosts'] = $boosts;
        }

        return Hydrator::object($this->mp->channels->setBoostsToUnblockRestrictions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Set a [custom emoji stickerset](https://core.telegram.org/api/custom-emoji) for supergroups.
     *     Only usable after reaching at least the [boost level »](https://core.telegram.org/api/boost)
     *     specified in the [`group_emoji_stickers_level_min`
     *     »](https://core.telegram.org/api/config#group-emoji-stickers-level-min) config parameter.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.setEmojiStickers.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The supergroup
     * @param Type\InputStickerSet|array $stickerset The custom emoji stickerset to associate to the
     *     supergroup
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setEmojiStickers(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel, 'stickerset' => $stickerset];

        return (bool) $this->mp->channels->setEmojiStickers(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Disable ads on the specified channel, for all users.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.restrictSponsoredMessages.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel.
     * @param bool|null $restricted Whether to disable or re-enable ads.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function restrictSponsoredMessages(
        int|string|array|object $channel,
        bool|null $restricted = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($restricted !== null) {
            $_args['restricted'] = $restricted;
        }

        return Hydrator::object($this->mp->channels->restrictSponsoredMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Globally search for posts from public [channels »](https://core.telegram.org/api/channel)
     *     (*including* those we aren't a member of) containing either a specific hashtag, *or* a full
     *     text query.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.searchPosts.html
     *
     * @param Type\InputPeer|int|string|array|object $offset_peer [Offsets for pagination, for more info
     *     click
     *     here](https://core.telegram.org/api/offsets)
     * @param string|null $hashtag The hashtag to search, without the `#` character.
     * @param string|null $query The full text query: each user has a limited amount of free full text
     *     search slots, after which payment is required, see [here
     *     »](https://core.telegram.org/api/search#posts-tab) for more info on
     *     the full flow.
     * @param int|null $offset_rate Initially 0, then set to the [`next_rate` parameter of
     *     messages.messagesSlice](https://docs.madelineproto.xyz/API_docs/constructors/messages.messagesSlice.html),
     *     or if that is absent, the `date` of the last returned message.
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $allow_paid_stars For full text post searches (`query`), allows payment of the
     *     specified amount of Stars for the search, see [here
     *     »](https://core.telegram.org/api/search#posts-tab) for more
     *     info on the full flow.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function searchPosts(
        int|string|array|object $offset_peer,
        string|null $hashtag = null,
        string|null $query = null,
        int|null $offset_rate = null,
        int|null $offset_id = null,
        int|null $limit = null,
        int|null $allow_paid_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['offset_peer' => $offset_peer];
        if ($hashtag !== null) {
            $_args['hashtag'] = $hashtag;
        }
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($offset_rate !== null) {
            $_args['offset_rate'] = $offset_rate;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }

        return Hydrator::object($this->mp->channels->searchPosts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Enable or disable [paid messages »](https://core.telegram.org/api/paid-messages) in this
     *     [supergroup](https://core.telegram.org/api/channel) or
     *     [monoforum](https://core.telegram.org/api/monoforum).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.updatePaidMessagesPrice.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Pass the supergroup ID for supergroups
     *     and the ID of the
     *     [channel](https://core.telegram.org/api/channel)
     *     to modify the setting in the associated
     *     monoforum.
     * @param bool|null $broadcast_messages_allowed Only usable for channels, enables or disables the
     *     associated [monoforum aka direct
     *     messages](https://core.telegram.org/api/monoforum).
     * @param int|null $send_paid_messages_stars Specifies the required amount of [Telegram
     *     Stars](https://core.telegram.org/api/stars) users must
     *     pay to send messages to the supergroup or monoforum.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updatePaidMessagesPrice(
        int|string|array|object $channel,
        bool|null $broadcast_messages_allowed = null,
        int|null $send_paid_messages_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($broadcast_messages_allowed !== null) {
            $_args['broadcast_messages_allowed'] = $broadcast_messages_allowed;
        }
        if ($send_paid_messages_stars !== null) {
            $_args['send_paid_messages_stars'] = $send_paid_messages_stars;
        }

        return Hydrator::object($this->mp->channels->updatePaidMessagesPrice(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Toggle autotranslation in a channel, for all users: see [here
     *     »](https://core.telegram.org/api/translation#autotranslation-for-channels) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.toggleAutotranslation.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel where to toggle
     *     autotranslation.
     * @param bool|null $enabled Whether to enable or disable autotranslation.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleAutotranslation(
        int|string|array|object $channel,
        bool|null $enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return Hydrator::object($this->mp->channels->toggleAutotranslation(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Can only be invoked by non-bot admins of a [monoforum
     *     »](https://core.telegram.org/api/monoforum), obtains the original sender of a message sent
     *     by other monoforum admins to the monoforum, on behalf of the channel associated to the
     *     monoforum.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.getMessageAuthor.html
     *
     * @param Type\InputChannel|int|string|array|object $channel ID of the monoforum.
     * @param int|null $id ID of the message sent by a monoforum admin.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function getMessageAuthor(
        int|string|array|object $channel,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = ['channel' => $channel];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->channels->getMessageAuthor(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * Check if the specified [global post search
     *     »](https://core.telegram.org/api/search#posts-tab) requires payment.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.checkSearchPostsFlood.html
     *
     * @param string|null $query The query.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\SearchPostsFlood
     */
    public function checkSearchPostsFlood(
        string|null $query = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\SearchPostsFlood
    {
        $_args = [];
        if ($query !== null) {
            $_args['query'] = $query;
        }

        return Hydrator::object($this->mp->channels->checkSearchPostsFlood(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\SearchPostsFlood::class);
    }

    /**
     * Changes the main profile tab of a channel, see [here
     *     »](https://core.telegram.org/api/profile#tabs) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.setMainProfileTab.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel.
     * @param Type\ProfileTab|array $tab The tab to set as main tab.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setMainProfileTab(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab|array $tab,
        array $_extra = [],
    ): bool
    {
        $_args = ['channel' => $channel, 'tab' => $tab];

        return (bool) $this->mp->channels->setMainProfileTab(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * channels.editChannelNews parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/channels.editChannelNews.html
     *
     * @param Type\InputChannel|int|string|array|object $channel
     * @param bool|null $news
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editChannelNews(
        int|string|array|object $channel,
        bool|null $news = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['channel' => $channel];
        if ($news !== null) {
            $_args['news'] = $news;
        }

        return Hydrator::object($this->mp->channels->editChannelNews(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }
}
