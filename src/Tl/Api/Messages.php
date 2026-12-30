<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "messages" (layer 239), tipizzati. Wrapper di $api->messages->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Messages
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Returns the list of messages by their IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMessages.html
     *
     * @param list<Type\InputMessage>|null $id Message ID list
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getMessages(
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Returns the current user dialog list.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDialogs.html
     *
     * @param Type\InputPeer|int|string|array|object $offset_peer [Offset peer for
     *     pagination](https://core.telegram.org/api/offsets)
     * @param bool|null $exclude_pinned Exclude pinned dialogs
     * @param int|null $folder_id [Peer folder ID, for more info click
     *     here](https://core.telegram.org/api/folders#peer-folders)
     * @param int|null $offset_date [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets) (`top_message` ID used
     *     for pagination)
     * @param int|null $limit Number of list elements to be returned
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Dialogs
     */
    public function getDialogs(
        int|string|array|object $offset_peer,
        bool|null $exclude_pinned = null,
        int|null $folder_id = null,
        int|null $offset_date = null,
        int|null $offset_id = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Dialogs
    {
        $_args = ['offset_peer' => $offset_peer];
        if ($exclude_pinned !== null) {
            $_args['exclude_pinned'] = $exclude_pinned;
        }
        if ($folder_id !== null) {
            $_args['folder_id'] = $folder_id;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getDialogs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Dialogs::class);
    }

    /**
     * Returns the conversation history with one interlocutor / within a chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Target peer
     * @param int|null $offset_id Only return messages starting from the specified message ID
     * @param int|null $offset_date Only return messages sent before the specified date
     * @param int|null $add_offset Number of list elements to be skipped, negative values are also
     *     accepted.
     * @param int|null $limit Number of results to return
     * @param int|null $max_id If a positive value was transferred, the method will return only messages
     *     with IDs less than **max_id**
     * @param int|null $min_id If a positive value was transferred, the method will return only messages
     *     with IDs more than **min_id**
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Result hash](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getHistory(
        int|string|array|object $peer,
        int|null $offset_id = null,
        int|null $offset_date = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Search for messages.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.search.html
     *
     * @param Type\InputPeer|int|string|array|object $peer User or chat, histories with which are
     *     searched, or
     *     [(inputPeerEmpty)](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerEmpty.html)
     *     constructor to search in all private chats
     *     and [normal groups (not channels)
     *     »](https://core.telegram.org/api/channel).
     *     Use
     *     [messages.searchGlobal](https://docs.madelineproto.xyz/API_docs/methods/messages.searchGlobal.html)
     *     to search globally in all chats, groups,
     *     supergroups and channels.
     * @param Type\MessagesFilter|array $filter Filter to return only specified message types
     * @param string|null $q Text search request
     * @param Type\InputPeer|int|string|array|object|null $from_id Only return messages sent by the
     *     specified user ID
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id Search within the [saved
     *     message dialog
     *     »](https://core.telegram.org/api/saved-messages)
     *     with this ID.
     * @param list<Type\Reaction>|null $saved_reaction You may search for [saved messages tagged
     *     »](https://core.telegram.org/api/saved-messages#tags)
     *     with one or more reactions using this flag.
     * @param int|null $top_msg_id [Thread ID](https://core.telegram.org/api/threads)
     * @param int|null $min_date If a positive value was transferred, only messages with a sending date
     *     bigger than the transferred one will be returned
     * @param int|null $max_date If a positive value was transferred, only messages with a sending date
     *     smaller than the transferred one will be returned
     * @param int|null $offset_id Only return messages starting from the specified message ID
     * @param int|null $add_offset [Additional offset](https://core.telegram.org/api/offsets)
     * @param int|null $limit [Number of results to return](https://core.telegram.org/api/offsets), can
     *     be 0 to only return the message counter.
     * @param int|null $max_id [Maximum message ID to return](https://core.telegram.org/api/offsets)
     * @param int|null $min_id [Minimum message ID to return](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function search(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter|array $filter,
        string|null $q = null,
        int|string|array|object|null $from_id = null,
        int|string|array|object|null $saved_peer_id = null,
        array|null $saved_reaction = null,
        int|null $top_msg_id = null,
        int|null $min_date = null,
        int|null $max_date = null,
        int|null $offset_id = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer, 'filter' => $filter];
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($from_id !== null) {
            $_args['from_id'] = $from_id;
        }
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }
        if ($saved_reaction !== null) {
            $_args['saved_reaction'] = $saved_reaction;
        }
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($min_date !== null) {
            $_args['min_date'] = $min_date;
        }
        if ($max_date !== null) {
            $_args['max_date'] = $max_date;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->search(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Marks message history as read.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Target user or group
     * @param int|null $max_id If a positive value is passed, only messages with identifiers less or
     *     equal than the given one will be read
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedMessages
     */
    public function readHistory(
        int|string|array|object $peer,
        int|null $max_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages
    {
        $_args = ['peer' => $peer];
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }

        return Hydrator::object($this->mp->messages->readHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages::class);
    }

    /**
     * Deletes communication history.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer User or chat, communication history of which
     *     will be deleted
     * @param bool|null $just_clear Just clear history for the current user, without actually removing
     *     messages for every chat user
     * @param bool|null $revoke Whether to delete the message history for all chat participants
     * @param int|null $max_id Maximum ID of message to delete
     * @param int|null $min_date Delete all messages newer than this UNIX timestamp
     * @param int|null $max_date Delete all messages older than this UNIX timestamp
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function deleteHistory(
        int|string|array|object $peer,
        bool|null $just_clear = null,
        bool|null $revoke = null,
        int|null $max_id = null,
        int|null $min_date = null,
        int|null $max_date = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($just_clear !== null) {
            $_args['just_clear'] = $just_clear;
        }
        if ($revoke !== null) {
            $_args['revoke'] = $revoke;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_date !== null) {
            $_args['min_date'] = $min_date;
        }
        if ($max_date !== null) {
            $_args['max_date'] = $max_date;
        }

        return Hydrator::object($this->mp->messages->deleteHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * Deletes messages by their identifiers.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteMessages.html
     *
     * @param bool|null $revoke Whether to delete messages for all participants of the chat
     * @param list<int>|null $id Message ID list
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedMessages
     */
    public function deleteMessages(
        bool|null $revoke = null,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages
    {
        $_args = [];
        if ($revoke !== null) {
            $_args['revoke'] = $revoke;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->deleteMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages::class);
    }

    /**
     * Confirms receipt of messages by a client, cancels PUSH-notification sending.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.receivedMessages.html
     *
     * @param int|null $max_id Maximum message ID available in a client.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\ReceivedNotifyMessage>
     */
    public function receivedMessages(
        int|null $max_id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }

        return Hydrator::list($this->mp->messages->receivedMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReceivedNotifyMessage::class);
    }

    /**
     * Sends a current user typing event (see
     *     [SendMessageAction](https://docs.madelineproto.xyz/API_docs/types/SendMessageAction.html) for
     *     all event types) to a conversation partner or group.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setTyping.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Target user or group
     * @param Type\SendMessageAction|array $action Type of action
     * @param int|null $top_msg_id [Topic ID](https://core.telegram.org/api/threads)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setTyping(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction|array $action,
        int|null $top_msg_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'action' => $action];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }

        return (bool) $this->mp->messages->setTyping(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Sends a message to a chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The destination where the message will be
     *     sent
     * @param bool|null $no_webpage Set this flag to disable generation of the webpage preview
     * @param bool|null $silent Send this message silently (no notifications for the receivers)
     * @param bool|null $background Send this message as background message
     * @param bool|null $clear_draft Clear the draft field
     * @param bool|null $noforwards Only for bots, disallows forwarding and saving of the messages, even
     *     if the destination chat doesn't have [content
     *     protection](https://telegram.org/blog/protected-content-delete-by-date-and-more)
     *     enabled
     * @param bool|null $update_stickersets_order Whether to move used stickersets to top, [see here for
     *     more info on this flag
     *     »](https://core.telegram.org/api/stickers#recent-stickersets)
     * @param bool|null $invert_media If set, any eventual webpage preview will be shown on top of the
     *     message instead of at the bottom.
     * @param bool|null $allow_paid_floodskip Bots only: if set, allows sending up to 1000 messages per
     *     second, ignoring [broadcasting
     *     limits](https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once)
     *     for a fee of 0.1 Telegram Stars per message. The relevant
     *     Stars will be withdrawn from the bot's balance.
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the message should be sent
     *     in reply to the specified message or story. Also
     *     used to quote other messages.
     * @param string|null $message The message
     * @param Type\ReplyMarkup|array|null $reply_markup Reply markup for sending bot buttons
     * @param list<Type\MessageEntity>|null $entities Message
     *     [entities](https://core.telegram.org/api/entities)
     *     for sending styled text
     * @param int|null $schedule_date Scheduled message date for [scheduled
     *     messages](https://core.telegram.org/api/scheduled-messages)
     * @param int|null $schedule_repeat_period
     * @param Type\InputPeer|int|string|array|object|null $send_as Send this message as the specified
     *     peer
     * @param Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut Add the message to the
     *     specified [quick reply
     *     shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts),
     *     instead.
     * @param int|null $effect Specifies a [message effect »](https://core.telegram.org/api/effects) to
     *     use for the message.
     * @param int|null $allow_paid_stars For [paid messages
     *     »](https://core.telegram.org/api/paid-messages), specifies the
     *     amount of [Telegram Stars](https://core.telegram.org/api/stars)
     *     the user has agreed to pay in order to send the message.
     * @param Type\SuggestedPost|array|null $suggested_post Used to [suggest a post to a channel, see
     *     here
     *     »](https://core.telegram.org/api/suggested-posts)
     *     for more info on the full flow.
     * @param Type\InputRichMessage|array|null $rich_message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendMessage(
        int|string|array|object $peer,
        bool|null $no_webpage = null,
        bool|null $silent = null,
        bool|null $background = null,
        bool|null $clear_draft = null,
        bool|null $noforwards = null,
        bool|null $update_stickersets_order = null,
        bool|null $invert_media = null,
        bool|null $allow_paid_floodskip = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        string|null $message = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup|array|null $reply_markup = null,
        array|null $entities = null,
        int|null $schedule_date = null,
        int|null $schedule_repeat_period = null,
        int|string|array|object|null $send_as = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut = null,
        int|null $effect = null,
        int|null $allow_paid_stars = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost|array|null $suggested_post = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $rich_message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($no_webpage !== null) {
            $_args['no_webpage'] = $no_webpage;
        }
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($background !== null) {
            $_args['background'] = $background;
        }
        if ($clear_draft !== null) {
            $_args['clear_draft'] = $clear_draft;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($update_stickersets_order !== null) {
            $_args['update_stickersets_order'] = $update_stickersets_order;
        }
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($allow_paid_floodskip !== null) {
            $_args['allow_paid_floodskip'] = $allow_paid_floodskip;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($reply_markup !== null) {
            $_args['reply_markup'] = $reply_markup;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($schedule_repeat_period !== null) {
            $_args['schedule_repeat_period'] = $schedule_repeat_period;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }
        if ($quick_reply_shortcut !== null) {
            $_args['quick_reply_shortcut'] = $quick_reply_shortcut;
        }
        if ($effect !== null) {
            $_args['effect'] = $effect;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }
        if ($suggested_post !== null) {
            $_args['suggested_post'] = $suggested_post;
        }
        if ($rich_message !== null) {
            $_args['rich_message'] = $rich_message;
        }

        return Hydrator::object($this->mp->messages->sendMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Send a media
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendMedia.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Destination
     * @param Type\InputMedia|array|object $media Attached media
     * @param bool|null $silent Send message silently (no notification should be triggered)
     * @param bool|null $background Send message in background
     * @param bool|null $clear_draft Clear the draft
     * @param bool|null $noforwards Only for bots, disallows forwarding and saving of the messages, even
     *     if the destination chat doesn't have [content
     *     protection](https://telegram.org/blog/protected-content-delete-by-date-and-more)
     *     enabled
     * @param bool|null $update_stickersets_order Whether to move used stickersets to top, [see here for
     *     more info on this flag
     *     »](https://core.telegram.org/api/stickers#recent-stickersets)
     * @param bool|null $invert_media If set, any eventual webpage preview will be shown on top of the
     *     message instead of at the bottom.
     * @param bool|null $allow_paid_floodskip Bots only: if set, allows sending up to 1000 messages per
     *     second, ignoring [broadcasting
     *     limits](https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once)
     *     for a fee of 0.1 Telegram Stars per message. The relevant
     *     Stars will be withdrawn from the bot's balance.
     * @param bool|null $transcribed
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the message should be sent
     *     in reply to the specified message or story.
     * @param string|null $message Caption
     * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
     * @param Type\ReplyMarkup|array|null $reply_markup Reply markup for bot keyboards
     * @param list<Type\MessageEntity>|null $entities Message
     *     [entities](https://core.telegram.org/api/entities)
     *     for styled text
     * @param int|null $schedule_date Scheduled message date for [scheduled
     *     messages](https://core.telegram.org/api/scheduled-messages)
     * @param int|null $schedule_repeat_period
     * @param Type\InputPeer|int|string|array|object|null $send_as Send this message as the specified
     *     peer
     * @param Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut Add the message to the
     *     specified [quick reply
     *     shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts),
     *     instead.
     * @param int|null $effect Specifies a [message effect »](https://core.telegram.org/api/effects) to
     *     use for the message.
     * @param int|null $allow_paid_stars For [paid messages
     *     »](https://core.telegram.org/api/paid-messages), specifies the
     *     amount of [Telegram Stars](https://core.telegram.org/api/stars)
     *     the user has agreed to pay in order to send the message.
     * @param Type\SuggestedPost|array|null $suggested_post Used to [suggest a post to a channel, see
     *     here
     *     »](https://core.telegram.org/api/suggested-posts)
     *     for more info on the full flow.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendMedia(
        int|string|array|object $peer,
        array|object $media,
        bool|null $silent = null,
        bool|null $background = null,
        bool|null $clear_draft = null,
        bool|null $noforwards = null,
        bool|null $update_stickersets_order = null,
        bool|null $invert_media = null,
        bool|null $allow_paid_floodskip = null,
        bool|null $transcribed = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        string|null $message = null,
        array|null $transcription_timestamps = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup|array|null $reply_markup = null,
        array|null $entities = null,
        int|null $schedule_date = null,
        int|null $schedule_repeat_period = null,
        int|string|array|object|null $send_as = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut = null,
        int|null $effect = null,
        int|null $allow_paid_stars = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost|array|null $suggested_post = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'media' => $media];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($background !== null) {
            $_args['background'] = $background;
        }
        if ($clear_draft !== null) {
            $_args['clear_draft'] = $clear_draft;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($update_stickersets_order !== null) {
            $_args['update_stickersets_order'] = $update_stickersets_order;
        }
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($allow_paid_floodskip !== null) {
            $_args['allow_paid_floodskip'] = $allow_paid_floodskip;
        }
        if ($transcribed !== null) {
            $_args['transcribed'] = $transcribed;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($transcription_timestamps !== null) {
            $_args['transcription_timestamps'] = $transcription_timestamps;
        }
        if ($reply_markup !== null) {
            $_args['reply_markup'] = $reply_markup;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($schedule_repeat_period !== null) {
            $_args['schedule_repeat_period'] = $schedule_repeat_period;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }
        if ($quick_reply_shortcut !== null) {
            $_args['quick_reply_shortcut'] = $quick_reply_shortcut;
        }
        if ($effect !== null) {
            $_args['effect'] = $effect;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }
        if ($suggested_post !== null) {
            $_args['suggested_post'] = $suggested_post;
        }

        return Hydrator::object($this->mp->messages->sendMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Forwards messages by their IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.forwardMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $from_peer Source of messages
     * @param Type\InputPeer|int|string|array|object $to_peer Destination peer
     * @param bool|null $silent Whether to send messages silently (no notification will be triggered on
     *     the destination clients)
     * @param bool|null $background Whether to send the message in background
     * @param bool|null $with_my_score When forwarding games, whether to include your score in the game
     * @param bool|null $drop_author Whether to forward messages without quoting the original author
     * @param bool|null $drop_media_captions Whether to strip captions from media
     * @param bool|null $noforwards Only for bots, disallows further re-forwarding and saving of the
     *     messages, even if the destination chat doesn't have [content
     *     protection](https://telegram.org/blog/protected-content-delete-by-date-and-more)
     *     enabled
     * @param bool|null $allow_paid_floodskip Bots only: if set, allows sending up to 1000 messages per
     *     second, ignoring [broadcasting
     *     limits](https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once)
     *     for a fee of 0.1 Telegram Stars per message. The relevant
     *     Stars will be withdrawn from the bot's balance.
     * @param bool|null $from_ephemeral
     * @param list<int>|null $id IDs of messages
     * @param int|null $top_msg_id Destination [forum
     *     topic](https://core.telegram.org/api/forum#forum-topics)
     * @param Type\InputReplyTo|array|null $reply_to Can only contain an
     *     [inputReplyToMonoForum](https://docs.madelineproto.xyz/API_docs/constructors/inputReplyToMonoForum.html),
     *     to forward messages to a [monoforum
     *     topic](https://core.telegram.org/api/monoforum)
     *     (mutually exclusive with `top_msg_id`).
     * @param int|null $schedule_date Scheduled message date for scheduled messages
     * @param int|null $schedule_repeat_period
     * @param Type\InputPeer|int|string|array|object|null $send_as Forward the messages as the specified
     *     peer
     * @param Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut Add the messages to the
     *     specified [quick reply
     *     shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts),
     *     instead.
     * @param int|null $effect
     * @param int|null $video_timestamp Start playing the video at the specified timestamp (seconds).
     * @param int|null $allow_paid_stars For [paid messages
     *     »](https://core.telegram.org/api/paid-messages), specifies the
     *     amount of [Telegram Stars](https://core.telegram.org/api/stars)
     *     the user has agreed to pay in order to send the message.
     * @param Type\SuggestedPost|array|null $suggested_post Used to [suggest a post to a channel, see
     *     here
     *     »](https://core.telegram.org/api/suggested-posts)
     *     for more info on the full flow.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function forwardMessages(
        int|string|array|object $from_peer,
        int|string|array|object $to_peer,
        bool|null $silent = null,
        bool|null $background = null,
        bool|null $with_my_score = null,
        bool|null $drop_author = null,
        bool|null $drop_media_captions = null,
        bool|null $noforwards = null,
        bool|null $allow_paid_floodskip = null,
        bool|null $from_ephemeral = null,
        array|null $id = null,
        int|null $top_msg_id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        int|null $schedule_date = null,
        int|null $schedule_repeat_period = null,
        int|string|array|object|null $send_as = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut = null,
        int|null $effect = null,
        int|null $video_timestamp = null,
        int|null $allow_paid_stars = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost|array|null $suggested_post = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['from_peer' => $from_peer, 'to_peer' => $to_peer];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($background !== null) {
            $_args['background'] = $background;
        }
        if ($with_my_score !== null) {
            $_args['with_my_score'] = $with_my_score;
        }
        if ($drop_author !== null) {
            $_args['drop_author'] = $drop_author;
        }
        if ($drop_media_captions !== null) {
            $_args['drop_media_captions'] = $drop_media_captions;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($allow_paid_floodskip !== null) {
            $_args['allow_paid_floodskip'] = $allow_paid_floodskip;
        }
        if ($from_ephemeral !== null) {
            $_args['from_ephemeral'] = $from_ephemeral;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($schedule_repeat_period !== null) {
            $_args['schedule_repeat_period'] = $schedule_repeat_period;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }
        if ($quick_reply_shortcut !== null) {
            $_args['quick_reply_shortcut'] = $quick_reply_shortcut;
        }
        if ($effect !== null) {
            $_args['effect'] = $effect;
        }
        if ($video_timestamp !== null) {
            $_args['video_timestamp'] = $video_timestamp;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }
        if ($suggested_post !== null) {
            $_args['suggested_post'] = $suggested_post;
        }

        return Hydrator::object($this->mp->messages->forwardMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Report a new incoming chat for spam, if the [peer
     *     settings](https://docs.madelineproto.xyz/API_docs/constructors/peerSettings.html) of the chat
     *     allow us to do that
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportSpam.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer to report
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportSpam(
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->messages->reportSpam(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get peer settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPeerSettings.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\PeerSettings
     */
    public function getPeerSettings(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerSettings
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->messages->getPeerSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerSettings::class);
    }

    /**
     * Report a message in a chat for violation of telegram's Terms of Service
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.report.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param list<int>|null $id IDs of messages to report
     * @param string|null $option Menu option, intially empty
     * @param string|null $message Comment for report moderation
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ReportResult
     */
    public function report(
        int|string|array|object $peer,
        array|null $id = null,
        string|null $option = null,
        string|null $message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($option !== null) {
            $_args['option'] = $option;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return Hydrator::object($this->mp->messages->report(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult::class);
    }

    /**
     * Returns chat basic info on their IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getChats.html
     *
     * @param list<int>|null $id List of chat IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getChats(
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getChats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * You cannot use this method directly, use the getPwrChat, getInfo, getFullInfo methods instead
     *     (see https://docs.madelineproto.xyz for more info)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getFullChat.html
     *
     * @param int|null $chat_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ChatFull
     */
    public function getFullChat(
        int|null $chat_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatFull
    {
        $_args = [];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }

        return Hydrator::object($this->mp->messages->getFullChat(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatFull::class);
    }

    /**
     * Changes chat name and sends a service message on it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatTitle.html
     *
     * @param int|null $chat_id
     * @param string|null $title New chat name, different from the old one
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editChatTitle(
        int|null $chat_id = null,
        string|null $title = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return Hydrator::object($this->mp->messages->editChatTitle(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Changes chat photo and sends a service message on it
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatPhoto.html
     *
     * @param Type\InputChatPhoto|array $photo Photo to be set
     * @param int|null $chat_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editChatPhoto(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatPhoto|array $photo,
        int|null $chat_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['photo' => $photo];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }

        return Hydrator::object($this->mp->messages->editChatPhoto(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Adds a user to a chat and sends a service message on it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.addChatUser.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID to be added
     * @param int|null $chat_id
     * @param int|null $fwd_limit Number of last messages to be forwarded
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\InvitedUsers
     */
    public function addChatUser(
        int|string|array|object $user_id,
        int|null $chat_id = null,
        int|null $fwd_limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers
    {
        $_args = ['user_id' => $user_id];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }
        if ($fwd_limit !== null) {
            $_args['fwd_limit'] = $fwd_limit;
        }

        return Hydrator::object($this->mp->messages->addChatUser(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers::class);
    }

    /**
     * Deletes a user from a chat and sends a service message on it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteChatUser.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID to be deleted
     * @param bool|null $revoke_history Remove the entire chat history of the specified user in this
     *     chat.
     * @param int|null $chat_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteChatUser(
        int|string|array|object $user_id,
        bool|null $revoke_history = null,
        int|null $chat_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['user_id' => $user_id];
        if ($revoke_history !== null) {
            $_args['revoke_history'] = $revoke_history;
        }
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }

        return Hydrator::object($this->mp->messages->deleteChatUser(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Creates a new chat.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.createChat.html
     *
     * @param list<Type\InputUser>|null $users List of user IDs to be invited
     * @param string|null $title Chat name
     * @param int|null $ttl_period Time-to-live of all messages that will be sent in the chat: once
     *     message.date+message.ttl_period === time(), the message will be
     *     deleted on the server, and must be deleted locally as well. You can
     *     use
     *     [messages.setDefaultHistoryTTL](https://docs.madelineproto.xyz/API_docs/methods/messages.setDefaultHistoryTTL.html)
     *     to edit this value later.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\InvitedUsers
     */
    public function createChat(
        array|null $users = null,
        string|null $title = null,
        int|null $ttl_period = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers
    {
        $_args = [];
        if ($users !== null) {
            $_args['users'] = $users;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($ttl_period !== null) {
            $_args['ttl_period'] = $ttl_period;
        }

        return Hydrator::object($this->mp->messages->createChat(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\InvitedUsers::class);
    }

    /**
     * You cannot use this method directly, instead use $MadelineProto->getDhConfig();
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDhConfig.html
     *
     * @param int|null $version Value of the **version** parameter from
     *     [messages.dhConfig](https://docs.madelineproto.xyz/API_docs/constructors/messages.dhConfig.html),
     *     available at the client
     * @param int|null $random_length Length of the required random sequence
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\DhConfig
     */
    public function getDhConfig(
        int|null $version = null,
        int|null $random_length = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DhConfig
    {
        $_args = [];
        if ($version !== null) {
            $_args['version'] = $version;
        }
        if ($random_length !== null) {
            $_args['random_length'] = $random_length;
        }

        return Hydrator::object($this->mp->messages->getDhConfig(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DhConfig::class);
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz for more info on
     *     handling secret chats
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestEncryption.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID
     * @param string|null $g_a `A = g ^ a mod p`, see
     *     [Wikipedia](https://en.wikipedia.org/wiki/Diffie%E2%80%93Hellman_key_exchange)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EncryptedChat
     */
    public function requestEncryption(
        int|string|array|object $user_id,
        string|null $g_a = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat
    {
        $_args = ['user_id' => $user_id];
        if ($g_a !== null) {
            $_args['g_a'] = $g_a;
        }

        return Hydrator::object($this->mp->messages->requestEncryption(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat::class);
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz for more info on
     *     handling secret chats
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.acceptEncryption.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer Secret chat ID
     * @param string|null $g_b `B = g ^ b mod p`, see
     *     [Wikipedia](https://en.wikipedia.org/wiki/Diffie%E2%80%93Hellman_key_exchange)
     * @param int|null $key_fingerprint
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EncryptedChat
     */
    public function acceptEncryption(
        int|array|object $peer,
        string|null $g_b = null,
        int|null $key_fingerprint = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat
    {
        $_args = ['peer' => $peer];
        if ($g_b !== null) {
            $_args['g_b'] = $g_b;
        }
        if ($key_fingerprint !== null) {
            $_args['key_fingerprint'] = $key_fingerprint;
        }

        return Hydrator::object($this->mp->messages->acceptEncryption(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedChat::class);
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz for more info on
     *     handling secret chats
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.discardEncryption.html
     *
     * @param bool|null $delete_history Whether to delete the entire chat history for the other user as
     *     well
     * @param int|null $chat_id Secret chat ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function discardEncryption(
        bool|null $delete_history = null,
        int|null $chat_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($delete_history !== null) {
            $_args['delete_history'] = $delete_history;
        }
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }

        return (bool) $this->mp->messages->discardEncryption(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Send typing event by the current user to a secret chat.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setEncryptedTyping.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer Secret chat ID
     * @param bool|null $typing Typing. **Possible values**:
     *     [(boolTrue)](https://docs.madelineproto.xyz/API_docs/constructors/boolTrue.html),
     *     if the user started typing and more than **5 seconds** have passed since
     *     the last request
     *     [(boolFalse)](https://docs.madelineproto.xyz/API_docs/constructors/boolFalse.html),
     *     if the user stopped typing
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setEncryptedTyping(
        int|array|object $peer,
        bool|null $typing = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($typing !== null) {
            $_args['typing'] = $typing;
        }

        return (bool) $this->mp->messages->setEncryptedTyping(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Marks message history within a secret chat as read.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readEncryptedHistory.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer Secret chat ID
     * @param int|null $max_date Maximum date value for received messages in history
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function readEncryptedHistory(
        int|array|object $peer,
        int|null $max_date = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($max_date !== null) {
            $_args['max_date'] = $max_date;
        }

        return (bool) $this->mp->messages->readEncryptedHistory(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Sends a text message to a secret chat.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendEncrypted.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer Secret chat ID
     * @param bool|null $silent Send encrypted message without a notification
     * @param string|null $data TL-serialization of
     *     [DecryptedMessage](https://docs.madelineproto.xyz/API_docs/types/DecryptedMessage.html)
     *     type, encrypted with a key that was created during chat initialization
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SentEncryptedMessage
     */
    public function sendEncrypted(
        int|array|object $peer,
        bool|null $silent = null,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage
    {
        $_args = ['peer' => $peer];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->messages->sendEncrypted(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage::class);
    }

    /**
     * Sends a message with a file attachment to a secret chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendEncryptedFile.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer Secret chat ID
     * @param Type\InputEncryptedFile|string|array|object $file File attachment for the secret chat
     * @param bool|null $silent Whether to send the file without triggering a notification
     * @param string|null $data TL-serialization of
     *     [DecryptedMessage](https://docs.madelineproto.xyz/API_docs/types/DecryptedMessage.html)
     *     type, encrypted with a key generated during chat initialization
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SentEncryptedMessage
     */
    public function sendEncryptedFile(
        int|array|object $peer,
        string|array|object $file,
        bool|null $silent = null,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage
    {
        $_args = ['peer' => $peer, 'file' => $file];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->messages->sendEncryptedFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage::class);
    }

    /**
     * Sends a service message to a secret chat.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendEncryptedService.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer Secret chat ID
     * @param string|null $data TL-serialization of
     *     [DecryptedMessage](https://docs.madelineproto.xyz/API_docs/types/DecryptedMessage.html)
     *     type, encrypted with a key generated during chat initialization
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SentEncryptedMessage
     */
    public function sendEncryptedService(
        int|array|object $peer,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage
    {
        $_args = ['peer' => $peer];
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->messages->sendEncryptedService(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SentEncryptedMessage::class);
    }

    /**
     * You cannot use this method directly
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.receivedQueue.html
     *
     * @param int|null $max_qts Maximum qts value available at the client
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function receivedQueue(
        int|null $max_qts = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($max_qts !== null) {
            $_args['max_qts'] = $max_qts;
        }

        return (array) Hydrator::deep($this->mp->messages->receivedQueue(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Report a secret chat for spam
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportEncryptedSpam.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer The secret chat to report
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportEncryptedSpam(
        int|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->messages->reportEncryptedSpam(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Notifies the sender about the recipient having listened a voice message or watched a video,
     *     emitting an
     *     [updateReadMessagesContents](https://docs.madelineproto.xyz/API_docs/constructors/updateReadMessagesContents.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readMessageContents.html
     *
     * @param list<int>|null $id Message ID list
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedMessages
     */
    public function readMessageContents(
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->readMessageContents(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedMessages::class);
    }

    /**
     * Get stickers by emoji
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getStickers.html
     *
     * @param string|null $emoticon The emoji
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Stickers
     */
    public function getStickers(
        string|null $emoticon = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Stickers
    {
        $_args = [];
        if ($emoticon !== null) {
            $_args['emoticon'] = $emoticon;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Stickers::class);
    }

    /**
     * Get all installed stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAllStickers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AllStickers
     */
    public function getAllStickers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getAllStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers::class);
    }

    /**
     * Get preview of webpage
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getWebPagePreview.html
     *
     * @param string|null $message Message from which to extract the preview
     * @param list<Type\MessageEntity>|null $entities [Message entities for styled
     *     text](https://core.telegram.org/api/entities)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\WebPagePreview
     */
    public function getWebPagePreview(
        string|null $message = null,
        array|null $entities = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WebPagePreview
    {
        $_args = [];
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }

        return Hydrator::object($this->mp->messages->getWebPagePreview(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WebPagePreview::class);
    }

    /**
     * Export an invite link for a chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.exportChatInvite.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param bool|null $legacy_revoke_permanent Legacy flag, reproducing legacy behavior of this
     *     method: if set, revokes all previous links before
     *     creating a new one. Kept for bot API BC, should not be
     *     used by modern clients.
     * @param bool|null $request_needed Whether admin confirmation is required before admitting each
     *     separate user into the chat
     * @param int|null $expire_date Expiration date
     * @param int|null $usage_limit Maximum number of users that can join using this link
     * @param string|null $title Description of the invite link, visible only to administrators
     * @param Type\StarsSubscriptionPricing|array|null $subscription_pricing For [Telegram Star
     *     subscriptions
     *     »](https://core.telegram.org/api/stars#star-subscriptions),
     *     contains the pricing of the
     *     subscription the user must
     *     activate to join the
     *     private channel.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ExportedChatInvite
     */
    public function exportChatInvite(
        int|string|array|object $peer,
        bool|null $legacy_revoke_permanent = null,
        bool|null $request_needed = null,
        int|null $expire_date = null,
        int|null $usage_limit = null,
        string|null $title = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing|array|null $subscription_pricing = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite
    {
        $_args = ['peer' => $peer];
        if ($legacy_revoke_permanent !== null) {
            $_args['legacy_revoke_permanent'] = $legacy_revoke_permanent;
        }
        if ($request_needed !== null) {
            $_args['request_needed'] = $request_needed;
        }
        if ($expire_date !== null) {
            $_args['expire_date'] = $expire_date;
        }
        if ($usage_limit !== null) {
            $_args['usage_limit'] = $usage_limit;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($subscription_pricing !== null) {
            $_args['subscription_pricing'] = $subscription_pricing;
        }

        return Hydrator::object($this->mp->messages->exportChatInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class);
    }

    /**
     * Check the validity of a chat invite link and get basic info about it
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.checkChatInvite.html
     *
     * @param string|null $hash Invite hash from [chat invite deep link
     *     »](https://core.telegram.org/api/links#chat-invite-links).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ChatInvite
     */
    public function checkChatInvite(
        string|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->checkChatInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ChatInvite::class);
    }

    /**
     * Import a chat invite and join a private chat/supergroup/channel
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.importChatInvite.html
     *
     * @param string|null $hash `hash` from a [chat invite deep
     *     link](https://core.telegram.org/api/links#chat-invite-links)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ChatInviteJoinResult
     */
    public function importChatInvite(
        string|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteJoinResult
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->importChatInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteJoinResult::class);
    }

    /**
     * Get info about a stickerset
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getStickerSet.html
     *
     * @param Type\InputStickerSet|array $stickerset Stickerset
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function getStickerSet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['stickerset' => $stickerset];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getStickerSet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Install a stickerset
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.installStickerSet.html
     *
     * @param Type\InputStickerSet|array $stickerset Stickerset to install
     * @param bool|null $archived Whether to archive stickerset
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSetInstallResult
     */
    public function installStickerSet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        bool|null $archived = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSetInstallResult
    {
        $_args = ['stickerset' => $stickerset];
        if ($archived !== null) {
            $_args['archived'] = $archived;
        }

        return Hydrator::object($this->mp->messages->installStickerSet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSetInstallResult::class);
    }

    /**
     * Uninstall a stickerset
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.uninstallStickerSet.html
     *
     * @param Type\InputStickerSet|array $stickerset The stickerset to uninstall
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function uninstallStickerSet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        array $_extra = [],
    ): bool
    {
        $_args = ['stickerset' => $stickerset];

        return (bool) $this->mp->messages->uninstallStickerSet(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Start a conversation with a bot using a [deep linking
     *     parameter](https://core.telegram.org/api/links#bot-links)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.startBot.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param Type\InputPeer|int|string|array|object $peer The chat where to start the bot, can be the
     *     bot's private chat or a group
     * @param string|null $start_param [Deep linking
     *     parameter](https://core.telegram.org/api/links#bot-links)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function startBot(
        int|string|array|object $bot,
        int|string|array|object $peer,
        string|null $start_param = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['bot' => $bot, 'peer' => $peer];
        if ($start_param !== null) {
            $_args['start_param'] = $start_param;
        }

        return Hydrator::object($this->mp->messages->startBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get and increase the view counter of a message sent or forwarded from a
     *     [channel](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMessagesViews.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the message was found
     * @param list<int>|null $id ID of message
     * @param bool|null $increment Whether to mark the message as viewed and increment the view counter
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\MessageViews
     */
    public function getMessagesViews(
        int|string|array|object $peer,
        array|null $id = null,
        bool|null $increment = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageViews
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($increment !== null) {
            $_args['increment'] = $increment;
        }

        return Hydrator::object($this->mp->messages->getMessagesViews(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageViews::class);
    }

    /**
     * Make a user admin in a [basic group](https://core.telegram.org/api/channel#basic-groups).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatAdmin.html
     *
     * @param Type\InputUser|int|string|array|object $user_id The user to make admin
     * @param int|null $chat_id
     * @param bool|null $is_admin Whether to make them admin
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editChatAdmin(
        int|string|array|object $user_id,
        int|null $chat_id = null,
        bool|null $is_admin = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['user_id' => $user_id];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }
        if ($is_admin !== null) {
            $_args['is_admin'] = $is_admin;
        }

        return (bool) $this->mp->messages->editChatAdmin(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Turn a [basic group into a supergroup](https://core.telegram.org/api/channel#migration)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.migrateChat.html
     *
     * @param int|null $chat_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function migrateChat(
        int|null $chat_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }

        return Hydrator::object($this->mp->messages->migrateChat(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Search for messages and peers globally
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.searchGlobal.html
     *
     * @param Type\MessagesFilter|array $filter Global search filter
     * @param Type\InputPeer|int|string|array|object $offset_peer [Offsets for pagination, for more info
     *     click
     *     here](https://core.telegram.org/api/offsets)
     * @param bool|null $broadcasts_only If set, only returns results from channels (used in the [global
     *     channel search tab
     *     »](https://core.telegram.org/api/search#global-search)).
     * @param bool|null $groups_only Whether to search only in groups
     * @param bool|null $users_only Whether to search only in private chats
     * @param int|null $folder_id [Peer folder ID, for more info click
     *     here](https://core.telegram.org/api/folders#peer-folders)
     * @param Type\InputChannel|int|string|array|object|null $community
     * @param string|null $q Query
     * @param int|null $min_date If a positive value was specified, the method will return only messages
     *     with date bigger than min_date
     * @param int|null $max_date If a positive value was transferred, the method will return only
     *     messages with date smaller than max_date
     * @param int|null $offset_rate Initially 0, then set to the [`next_rate` parameter of
     *     messages.messagesSlice](https://docs.madelineproto.xyz/API_docs/constructors/messages.messagesSlice.html),
     *     or if that is absent, the `date` of the last returned message.
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function searchGlobal(
        \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter|array $filter,
        int|string|array|object $offset_peer,
        bool|null $broadcasts_only = null,
        bool|null $groups_only = null,
        bool|null $users_only = null,
        int|null $folder_id = null,
        int|string|array|object|null $community = null,
        string|null $q = null,
        int|null $min_date = null,
        int|null $max_date = null,
        int|null $offset_rate = null,
        int|null $offset_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['filter' => $filter, 'offset_peer' => $offset_peer];
        if ($broadcasts_only !== null) {
            $_args['broadcasts_only'] = $broadcasts_only;
        }
        if ($groups_only !== null) {
            $_args['groups_only'] = $groups_only;
        }
        if ($users_only !== null) {
            $_args['users_only'] = $users_only;
        }
        if ($folder_id !== null) {
            $_args['folder_id'] = $folder_id;
        }
        if ($community !== null) {
            $_args['community'] = $community;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($min_date !== null) {
            $_args['min_date'] = $min_date;
        }
        if ($max_date !== null) {
            $_args['max_date'] = $max_date;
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

        return Hydrator::object($this->mp->messages->searchGlobal(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Reorder installed stickersets
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reorderStickerSets.html
     *
     * @param bool|null $masks Reorder mask stickersets
     * @param bool|null $emojis Reorder [custom emoji
     *     stickersets](https://core.telegram.org/api/custom-emoji)
     * @param list<int>|null $order New stickerset order by stickerset IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderStickerSets(
        bool|null $masks = null,
        bool|null $emojis = null,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($masks !== null) {
            $_args['masks'] = $masks;
        }
        if ($emojis !== null) {
            $_args['emojis'] = $emojis;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->messages->reorderStickerSets(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get a document by its SHA256 hash, mainly used for gifs
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDocumentByHash.html
     *
     * @param string|null $sha256 SHA256 of file
     * @param int|null $size Size of the file in bytes
     * @param string|null $mime_type Mime type
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Document
     */
    public function getDocumentByHash(
        string|null $sha256 = null,
        int|null $size = null,
        string|null $mime_type = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Document
    {
        $_args = [];
        if ($sha256 !== null) {
            $_args['sha256'] = $sha256;
        }
        if ($size !== null) {
            $_args['size'] = $size;
        }
        if ($mime_type !== null) {
            $_args['mime_type'] = $mime_type;
        }

        return Hydrator::object($this->mp->messages->getDocumentByHash(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Document::class);
    }

    /**
     * Get saved GIFs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSavedGifs.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SavedGifs
     */
    public function getSavedGifs(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedGifs
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getSavedGifs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedGifs::class);
    }

    /**
     * Add GIF to saved gifs list
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.saveGif.html
     *
     * @param Type\InputDocument|array|object $id GIF to save
     * @param bool|null $unsave Whether to remove GIF from saved gifs list
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveGif(
        array|object $id,
        bool|null $unsave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return (bool) $this->mp->messages->saveGif(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Query an inline bot
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getInlineBotResults.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot to query
     * @param Type\InputPeer|int|string|array|object $peer The currently opened chat
     * @param Type\InputGeoPoint|array|null $geo_point The geolocation, if requested
     * @param string|null $query The query
     * @param string|null $offset The offset within the results, will be passed directly as-is to the
     *     bot.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotResults
     */
    public function getInlineBotResults(
        int|string|array|object $bot,
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGeoPoint|array|null $geo_point = null,
        string|null $query = null,
        string|null $offset = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotResults
    {
        $_args = ['bot' => $bot, 'peer' => $peer];
        if ($geo_point !== null) {
            $_args['geo_point'] = $geo_point;
        }
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }

        return Hydrator::object($this->mp->messages->getInlineBotResults(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotResults::class);
    }

    /**
     * Answer an inline query, for bots only
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setInlineBotResults.html
     *
     * @param bool|null $gallery Set this flag if the results are composed of media files
     * @param bool|null $private Set this flag if results may be cached on the server side only for the
     *     user that sent the query. By default, results may be returned to any
     *     user who sends the same query
     * @param int|null $query_id Unique identifier for the answered query
     * @param list<Type\InputBotInlineResult>|null $results Vector of results for the inline query
     * @param int|null $cache_time The maximum amount of time in seconds that the result of the inline
     *     query may be cached on the server. Defaults to 300.
     * @param string|null $next_offset Pass the offset that a client should send in the next query with
     *     the same text to receive more results. Pass an empty string if
     *     there are no more results or if you don't support pagination.
     *     Offset length can't exceed 64 bytes.
     * @param Type\InlineBotSwitchPM|array|null $switch_pm If passed, clients will display a button on
     *     top of the remaining inline result list with
     *     the specified text, that switches the user to
     *     a private chat with the bot and sends the bot
     *     a start message with a certain parameter.
     * @param Type\InlineBotWebView|array|null $switch_webview If passed, clients will display a button
     *     on top of the remaining inline result
     *     list with the specified text, that
     *     switches the user to the specified
     *     [inline mode mini
     *     app](https://core.telegram.org/api/bots/webapps#inline-mode-mini-apps).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setInlineBotResults(
        bool|null $gallery = null,
        bool|null $private = null,
        int|null $query_id = null,
        array|null $results = null,
        int|null $cache_time = null,
        string|null $next_offset = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InlineBotSwitchPM|array|null $switch_pm = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InlineBotWebView|array|null $switch_webview = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($gallery !== null) {
            $_args['gallery'] = $gallery;
        }
        if ($private !== null) {
            $_args['private'] = $private;
        }
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($results !== null) {
            $_args['results'] = $results;
        }
        if ($cache_time !== null) {
            $_args['cache_time'] = $cache_time;
        }
        if ($next_offset !== null) {
            $_args['next_offset'] = $next_offset;
        }
        if ($switch_pm !== null) {
            $_args['switch_pm'] = $switch_pm;
        }
        if ($switch_webview !== null) {
            $_args['switch_webview'] = $switch_webview;
        }

        return (bool) $this->mp->messages->setInlineBotResults(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Send a result obtained using
     *     [messages.getInlineBotResults](https://docs.madelineproto.xyz/API_docs/methods/messages.getInlineBotResults.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendInlineBotResult.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Destination
     * @param bool|null $silent Whether to send the message silently (no notification will be triggered
     *     on the other client)
     * @param bool|null $background Whether to send the message in background
     * @param bool|null $clear_draft Whether to clear the [draft](https://core.telegram.org/api/drafts)
     * @param bool|null $hide_via Whether to hide the `via @botname` in the resulting message (only for
     *     bot usernames encountered in the
     *     [config](https://docs.madelineproto.xyz/API_docs/constructors/config.html))
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the message should be sent
     *     in reply to the specified message or story.
     * @param int|null $query_id Query ID from
     *     [messages.getInlineBotResults](https://docs.madelineproto.xyz/API_docs/methods/messages.getInlineBotResults.html)
     * @param string|null $id Result ID from
     *     [messages.getInlineBotResults](https://docs.madelineproto.xyz/API_docs/methods/messages.getInlineBotResults.html)
     * @param int|null $schedule_date Scheduled message date for scheduled messages
     * @param Type\InputPeer|int|string|array|object|null $send_as Send this message as the specified
     *     peer
     * @param Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut Add the message to the
     *     specified [quick reply
     *     shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts),
     *     instead.
     * @param int|null $allow_paid_stars For [paid messages
     *     »](https://core.telegram.org/api/paid-messages), specifies the
     *     amount of [Telegram Stars](https://core.telegram.org/api/stars)
     *     the user has agreed to pay in order to send the message.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendInlineBotResult(
        int|string|array|object $peer,
        bool|null $silent = null,
        bool|null $background = null,
        bool|null $clear_draft = null,
        bool|null $hide_via = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        int|null $query_id = null,
        string|null $id = null,
        int|null $schedule_date = null,
        int|string|array|object|null $send_as = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut = null,
        int|null $allow_paid_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($background !== null) {
            $_args['background'] = $background;
        }
        if ($clear_draft !== null) {
            $_args['clear_draft'] = $clear_draft;
        }
        if ($hide_via !== null) {
            $_args['hide_via'] = $hide_via;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }
        if ($quick_reply_shortcut !== null) {
            $_args['quick_reply_shortcut'] = $quick_reply_shortcut;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }

        return Hydrator::object($this->mp->messages->sendInlineBotResult(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Find out if a media message's caption can be edited
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMessageEditData.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the media was sent
     * @param int|null $id ID of message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\MessageEditData
     */
    public function getMessageEditData(
        int|string|array|object $peer,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageEditData
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getMessageEditData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageEditData::class);
    }

    /**
     * Edit message
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Where was the message sent
     * @param bool|null $no_webpage Disable webpage preview
     * @param bool|null $invert_media If set, any eventual webpage preview will be shown on top of the
     *     message instead of at the bottom.
     * @param bool|null $transcribed
     * @param int|null $id ID of the message to edit
     * @param string|null $message New message
     * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
     * @param Type\InputMedia|array|object|null $media New attached media
     * @param Type\ReplyMarkup|array|null $reply_markup Reply markup for inline keyboards
     * @param list<Type\MessageEntity>|null $entities [Message entities for styled
     *     text](https://core.telegram.org/api/entities)
     * @param int|null $schedule_date Scheduled message date for [scheduled
     *     messages](https://core.telegram.org/api/scheduled-messages)
     * @param int|null $schedule_repeat_period
     * @param int|null $quick_reply_shortcut_id If specified, edits a [quick reply shortcut message,
     *     instead
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts).
     * @param Type\InputRichMessage|array|null $rich_message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editMessage(
        int|string|array|object $peer,
        bool|null $no_webpage = null,
        bool|null $invert_media = null,
        bool|null $transcribed = null,
        int|null $id = null,
        string|null $message = null,
        array|null $transcription_timestamps = null,
        array|object|null $media = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup|array|null $reply_markup = null,
        array|null $entities = null,
        int|null $schedule_date = null,
        int|null $schedule_repeat_period = null,
        int|null $quick_reply_shortcut_id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $rich_message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($no_webpage !== null) {
            $_args['no_webpage'] = $no_webpage;
        }
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($transcribed !== null) {
            $_args['transcribed'] = $transcribed;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($transcription_timestamps !== null) {
            $_args['transcription_timestamps'] = $transcription_timestamps;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($reply_markup !== null) {
            $_args['reply_markup'] = $reply_markup;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($schedule_repeat_period !== null) {
            $_args['schedule_repeat_period'] = $schedule_repeat_period;
        }
        if ($quick_reply_shortcut_id !== null) {
            $_args['quick_reply_shortcut_id'] = $quick_reply_shortcut_id;
        }
        if ($rich_message !== null) {
            $_args['rich_message'] = $rich_message;
        }

        return Hydrator::object($this->mp->messages->editMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Edit an inline bot message
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editInlineBotMessage.html
     *
     * @param Type\InputBotInlineMessageID|array $id Sent inline message ID
     * @param bool|null $no_webpage Disable webpage preview
     * @param bool|null $invert_media If set, any eventual webpage preview will be shown on top of the
     *     message instead of at the bottom.
     * @param bool|null $transcribed
     * @param string|null $message Message
     * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
     * @param Type\InputMedia|array|object|null $media Media
     * @param Type\ReplyMarkup|array|null $reply_markup Reply markup for inline keyboards
     * @param list<Type\MessageEntity>|null $entities [Message entities for styled
     *     text](https://core.telegram.org/api/entities)
     * @param Type\InputRichMessage|array|null $rich_message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editInlineBotMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID|array $id,
        bool|null $no_webpage = null,
        bool|null $invert_media = null,
        bool|null $transcribed = null,
        string|null $message = null,
        array|null $transcription_timestamps = null,
        array|object|null $media = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup|array|null $reply_markup = null,
        array|null $entities = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $rich_message = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($no_webpage !== null) {
            $_args['no_webpage'] = $no_webpage;
        }
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($transcribed !== null) {
            $_args['transcribed'] = $transcribed;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($transcription_timestamps !== null) {
            $_args['transcription_timestamps'] = $transcription_timestamps;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($reply_markup !== null) {
            $_args['reply_markup'] = $reply_markup;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($rich_message !== null) {
            $_args['rich_message'] = $rich_message;
        }

        return (bool) $this->mp->messages->editInlineBotMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Press an inline callback button and get a callback answer from the bot
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getBotCallbackAnswer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Where was the inline keyboard sent
     * @param bool|null $game Whether this is a "play game" button
     * @param int|null $msg_id ID of the Message with the inline keyboard
     * @param string|null $data Callback data
     * @param Type\InputCheckPasswordSRP|array|null $password For buttons [requiring you to verify your
     *     identity with your 2FA
     *     password](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonCallback.html),
     *     the SRP payload generated using
     *     [SRP](https://core.telegram.org/api/srp).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotCallbackAnswer
     */
    public function getBotCallbackAnswer(
        int|string|array|object $peer,
        bool|null $game = null,
        int|null $msg_id = null,
        string|null $data = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array|null $password = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotCallbackAnswer
    {
        $_args = ['peer' => $peer];
        if ($game !== null) {
            $_args['game'] = $game;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($data !== null) {
            $_args['data'] = $data;
        }
        if ($password !== null) {
            $_args['password'] = $password;
        }

        return Hydrator::object($this->mp->messages->getBotCallbackAnswer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotCallbackAnswer::class);
    }

    /**
     * Set the callback answer to a user button press (bots only)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setBotCallbackAnswer.html
     *
     * @param bool|null $alert Whether to show the message as a popup instead of a toast notification
     * @param int|null $query_id Query ID
     * @param string|null $message Popup to show
     * @param string|null $url URL to open
     * @param int|null $cache_time Cache validity
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotCallbackAnswer(
        bool|null $alert = null,
        int|null $query_id = null,
        string|null $message = null,
        string|null $url = null,
        int|null $cache_time = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($alert !== null) {
            $_args['alert'] = $alert;
        }
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($cache_time !== null) {
            $_args['cache_time'] = $cache_time;
        }

        return (bool) $this->mp->messages->setBotCallbackAnswer(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get dialog info of specified peers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPeerDialogs.html
     *
     * @param list<Type\InputDialogPeer>|null $peers Peers
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\PeerDialogs
     */
    public function getPeerDialogs(
        array|null $peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerDialogs
    {
        $_args = [];
        if ($peers !== null) {
            $_args['peers'] = $peers;
        }

        return Hydrator::object($this->mp->messages->getPeerDialogs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerDialogs::class);
    }

    /**
     * Save a message [draft](https://core.telegram.org/api/drafts) associated to a chat.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.saveDraft.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Destination of the message that should be
     *     sent
     * @param bool|null $no_webpage Disable generation of the webpage preview
     * @param bool|null $invert_media If set, any eventual webpage preview will be shown on top of the
     *     message instead of at the bottom.
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the message should be sent
     *     in reply to the specified message or story.
     * @param string|null $message The draft
     * @param list<Type\MessageEntity>|null $entities Message
     *     [entities](https://core.telegram.org/api/entities)
     *     for styled text
     * @param Type\InputMedia|array|object|null $media Attached media
     * @param int|null $effect Specifies a [message effect »](https://core.telegram.org/api/effects) to
     *     use for the message.
     * @param Type\SuggestedPost|array|null $suggested_post Used to [suggest a post to a channel, see
     *     here
     *     »](https://core.telegram.org/api/suggested-posts)
     *     for more info on the full flow.
     * @param Type\InputRichMessage|array|null $rich_message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveDraft(
        int|string|array|object $peer,
        bool|null $no_webpage = null,
        bool|null $invert_media = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        string|null $message = null,
        array|null $entities = null,
        array|object|null $media = null,
        int|null $effect = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost|array|null $suggested_post = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $rich_message = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($no_webpage !== null) {
            $_args['no_webpage'] = $no_webpage;
        }
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($effect !== null) {
            $_args['effect'] = $effect;
        }
        if ($suggested_post !== null) {
            $_args['suggested_post'] = $suggested_post;
        }
        if ($rich_message !== null) {
            $_args['rich_message'] = $rich_message;
        }

        return (bool) $this->mp->messages->saveDraft(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Return all message [drafts](https://core.telegram.org/api/drafts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAllDrafts.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getAllDrafts(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];

        return Hydrator::object($this->mp->messages->getAllDrafts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get featured stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getFeaturedStickers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FeaturedStickers
     */
    public function getFeaturedStickers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getFeaturedStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers::class);
    }

    /**
     * Mark new featured stickers as read
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readFeaturedStickers.html
     *
     * @param list<int>|null $id IDs of stickersets to mark as read
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function readFeaturedStickers(
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->messages->readFeaturedStickers(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get recent stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getRecentStickers.html
     *
     * @param bool|null $attached Get stickers recently attached to photo or video files
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\RecentStickers
     */
    public function getRecentStickers(
        bool|null $attached = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\RecentStickers
    {
        $_args = [];
        if ($attached !== null) {
            $_args['attached'] = $attached;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getRecentStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\RecentStickers::class);
    }

    /**
     * Add/remove sticker from recent stickers list
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.saveRecentSticker.html
     *
     * @param Type\InputDocument|array|object $id Sticker
     * @param bool|null $attached Whether to add/remove stickers recently attached to photo or video
     *     files
     * @param bool|null $unsave Whether to save or unsave the sticker
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveRecentSticker(
        array|object $id,
        bool|null $attached = null,
        bool|null $unsave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($attached !== null) {
            $_args['attached'] = $attached;
        }
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return (bool) $this->mp->messages->saveRecentSticker(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Clear recent stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.clearRecentStickers.html
     *
     * @param bool|null $attached Set this flag to clear the list of stickers recently attached to photo
     *     or video files
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function clearRecentStickers(
        bool|null $attached = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($attached !== null) {
            $_args['attached'] = $attached;
        }

        return (bool) $this->mp->messages->clearRecentStickers(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get all archived stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getArchivedStickers.html
     *
     * @param bool|null $masks Get [mask stickers](https://core.telegram.org/api/stickers#mask-stickers)
     * @param bool|null $emojis Get [custom emoji stickers](https://core.telegram.org/api/custom-emoji)
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ArchivedStickers
     */
    public function getArchivedStickers(
        bool|null $masks = null,
        bool|null $emojis = null,
        int|null $offset_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ArchivedStickers
    {
        $_args = [];
        if ($masks !== null) {
            $_args['masks'] = $masks;
        }
        if ($emojis !== null) {
            $_args['emojis'] = $emojis;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getArchivedStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ArchivedStickers::class);
    }

    /**
     * Get installed mask stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMaskStickers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AllStickers
     */
    public function getMaskStickers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getMaskStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers::class);
    }

    /**
     * Get stickers attached to a photo or video
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAttachedStickers.html
     *
     * @param Type\InputStickeredMedia|array $media Stickered media
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\StickerSetCovered>
     */
    public function getAttachedStickers(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickeredMedia|array $media,
        array $_extra = [],
    ): array
    {
        $_args = ['media' => $media];

        return Hydrator::list($this->mp->messages->getAttachedStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StickerSetCovered::class);
    }

    /**
     * Use this method to set the score of the specified user in a game sent as a normal message
     *     (bots only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setGameScore.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Unique identifier of target chat
     * @param Type\InputUser|int|string|array|object $user_id User identifier
     * @param bool|null $edit_message Set this flag if the game message should be automatically edited
     *     to include the current scoreboard
     * @param bool|null $force Set this flag if the high score is allowed to decrease. This can be
     *     useful when fixing mistakes or banning cheaters
     * @param int|null $id Identifier of the sent message
     * @param int|null $score New score
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setGameScore(
        int|string|array|object $peer,
        int|string|array|object $user_id,
        bool|null $edit_message = null,
        bool|null $force = null,
        int|null $id = null,
        int|null $score = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'user_id' => $user_id];
        if ($edit_message !== null) {
            $_args['edit_message'] = $edit_message;
        }
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($score !== null) {
            $_args['score'] = $score;
        }

        return Hydrator::object($this->mp->messages->setGameScore(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Use this method to set the score of the specified user in a game sent as an inline message
     *     (bots only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setInlineGameScore.html
     *
     * @param Type\InputBotInlineMessageID|array $id ID of the inline message
     * @param Type\InputUser|int|string|array|object $user_id User identifier
     * @param bool|null $edit_message Set this flag if the game message should be automatically edited
     *     to include the current scoreboard
     * @param bool|null $force Set this flag if the high score is allowed to decrease. This can be
     *     useful when fixing mistakes or banning cheaters
     * @param int|null $score New score
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setInlineGameScore(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID|array $id,
        int|string|array|object $user_id,
        bool|null $edit_message = null,
        bool|null $force = null,
        int|null $score = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id, 'user_id' => $user_id];
        if ($edit_message !== null) {
            $_args['edit_message'] = $edit_message;
        }
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($score !== null) {
            $_args['score'] = $score;
        }

        return (bool) $this->mp->messages->setInlineGameScore(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get highscores of a game
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getGameHighScores.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Where was the game sent
     * @param Type\InputUser|int|string|array|object $user_id Get high scores made by a certain user
     * @param int|null $id ID of message with game media attachment
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\HighScores
     */
    public function getGameHighScores(
        int|string|array|object $peer,
        int|string|array|object $user_id,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HighScores
    {
        $_args = ['peer' => $peer, 'user_id' => $user_id];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getGameHighScores(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HighScores::class);
    }

    /**
     * Get highscores of a game sent using an inline bot
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getInlineGameHighScores.html
     *
     * @param Type\InputBotInlineMessageID|array $id ID of inline message
     * @param Type\InputUser|int|string|array|object $user_id Get high scores of a certain user
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\HighScores
     */
    public function getInlineGameHighScores(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID|array $id,
        int|string|array|object $user_id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HighScores
    {
        $_args = ['id' => $id, 'user_id' => $user_id];

        return Hydrator::object($this->mp->messages->getInlineGameHighScores(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HighScores::class);
    }

    /**
     * Get chats in common with a user
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getCommonChats.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID
     * @param int|null $max_id Maximum ID of chat to return (see
     *     [pagination](https://core.telegram.org/api/offsets))
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getCommonChats(
        int|string|array|object $user_id,
        int|null $max_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = ['user_id' => $user_id];
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getCommonChats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * Get [instant view](https://instantview.telegram.org) page
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getWebPage.html
     *
     * @param string|null $url URL of IV page to fetch
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\WebPage
     */
    public function getWebPage(
        string|null $url = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WebPage
    {
        $_args = [];
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getWebPage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WebPage::class);
    }

    /**
     * Pin/unpin a dialog
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleDialogPin.html
     *
     * @param Type\InputDialogPeer|array $peer The dialog to pin
     * @param bool|null $pinned Whether to pin or unpin the dialog
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleDialogPin(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputDialogPeer|array $peer,
        bool|null $pinned = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($pinned !== null) {
            $_args['pinned'] = $pinned;
        }

        return (bool) $this->mp->messages->toggleDialogPin(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reorder pinned dialogs
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reorderPinnedDialogs.html
     *
     * @param bool|null $force If set, dialogs pinned server-side but not present in the `order` field
     *     will be unpinned.
     * @param int|null $folder_id [Peer folder ID, for more info click
     *     here](https://core.telegram.org/api/folders#peer-folders)
     * @param list<Type\InputDialogPeer>|null $order New dialog order
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderPinnedDialogs(
        bool|null $force = null,
        int|null $folder_id = null,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($folder_id !== null) {
            $_args['folder_id'] = $folder_id;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->messages->reorderPinnedDialogs(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get pinned dialogs
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPinnedDialogs.html
     *
     * @param int|null $folder_id [Peer folder ID, for more info click
     *     here](https://core.telegram.org/api/folders#peer-folders)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\PeerDialogs
     */
    public function getPinnedDialogs(
        int|null $folder_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerDialogs
    {
        $_args = [];
        if ($folder_id !== null) {
            $_args['folder_id'] = $folder_id;
        }

        return Hydrator::object($this->mp->messages->getPinnedDialogs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerDialogs::class);
    }

    /**
     * If you sent an invoice requesting a shipping address and the parameter is_flexible was
     *     specified, the bot will receive an
     *     [updateBotShippingQuery](https://docs.madelineproto.xyz/API_docs/constructors/updateBotShippingQuery.html)
     *     update. Use this method to reply to shipping queries.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setBotShippingResults.html
     *
     * @param int|null $query_id Unique identifier for the query to be answered
     * @param string|null $error Error message in human readable form that explains why it is impossible
     *     to complete the order (e.g. "Sorry, delivery to your desired address is
     *     unavailable"). Telegram will display this message to the user.
     * @param list<Type\ShippingOption>|null $shipping_options A vector of available shipping options.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotShippingResults(
        int|null $query_id = null,
        string|null $error = null,
        array|null $shipping_options = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($error !== null) {
            $_args['error'] = $error;
        }
        if ($shipping_options !== null) {
            $_args['shipping_options'] = $shipping_options;
        }

        return (bool) $this->mp->messages->setBotShippingResults(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Once the user has confirmed their payment and shipping details, the bot receives an
     *     [updateBotPrecheckoutQuery](https://docs.madelineproto.xyz/API_docs/constructors/updateBotPrecheckoutQuery.html)
     *     update.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setBotPrecheckoutResults.html
     *
     * @param bool|null $success Set this flag if everything is alright (goods are available, etc.) and
     *     the bot is ready to proceed with the order, otherwise do not set it,
     *     and set the `error` field, instead
     * @param int|null $query_id Unique identifier for the query to be answered
     * @param string|null $error Required if the `success` isn't set. Error message in human readable
     *     form that explains the reason for failure to proceed with the checkout
     *     (e.g. "Sorry, somebody just bought the last of our amazing black
     *     T-shirts while you were busy filling out your payment details. Please
     *     choose a different color or garment!"). Telegram will display this
     *     message to the user.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotPrecheckoutResults(
        bool|null $success = null,
        int|null $query_id = null,
        string|null $error = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($success !== null) {
            $_args['success'] = $success;
        }
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($error !== null) {
            $_args['error'] = $error;
        }

        return (bool) $this->mp->messages->setBotPrecheckoutResults(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Upload a file and associate it to a chat (without actually sending it to the chat)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.uploadMedia.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat, can be
     *     [inputPeerEmpty](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerEmpty.html)
     *     for bots and
     *     [inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html)
     *     for users.
     * @param Type\InputMedia|array|object $media File uploaded in chunks as described in [files
     *     »](https://core.telegram.org/api/files)
     * @param string|null $business_connection_id Whether the media will be used only in the specified
     *     [business connection
     *     »](https://core.telegram.org/api/bots/connected-business-bots),
     *     and not directly by the bot.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\MessageMedia
     */
    public function uploadMedia(
        int|string|array|object $peer,
        array|object $media,
        string|null $business_connection_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
    {
        $_args = ['peer' => $peer, 'media' => $media];
        if ($business_connection_id !== null) {
            $_args['business_connection_id'] = $business_connection_id;
        }

        return Hydrator::object($this->mp->messages->uploadMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class);
    }

    /**
     * Notify the other user in a private chat that a screenshot of the chat was taken
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendScreenshotNotification.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Other user
     * @param Type\InputReplyTo|array $reply_to Indicates the message that was screenshotted (the
     *     specified message ID can also be `0` to avoid indicating
     *     any specific message).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendScreenshotNotification(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array $reply_to,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'reply_to' => $reply_to];

        return Hydrator::object($this->mp->messages->sendScreenshotNotification(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get faved stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getFavedStickers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FavedStickers
     */
    public function getFavedStickers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FavedStickers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getFavedStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FavedStickers::class);
    }

    /**
     * Mark or unmark a sticker as favorite
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.faveSticker.html
     *
     * @param Type\InputDocument|array|object $id Sticker in question
     * @param bool|null $unfave Whether to add or remove a sticker from favorites
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function faveSticker(
        array|object $id,
        bool|null $unfave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($unfave !== null) {
            $_args['unfave'] = $unfave;
        }

        return (bool) $this->mp->messages->faveSticker(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get unread messages where we were mentioned
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getUnreadMentions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to look for mentions
     * @param int|null $top_msg_id If set, considers only messages within the specified [forum
     *     topic](https://core.telegram.org/api/forum#forum-topics)
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $add_offset [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $max_id Maximum message ID to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $min_id Minimum message ID to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getUnreadMentions(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        int|null $offset_id = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }

        return Hydrator::object($this->mp->messages->getUnreadMentions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Mark mentions as read
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readMentions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Dialog
     * @param int|null $top_msg_id Mark as read only mentions within the specified [forum
     *     topic](https://core.telegram.org/api/forum#forum-topics)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function readMentions(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }

        return Hydrator::object($this->mp->messages->readMentions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * Get live location history of a certain user
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getRecentLocations.html
     *
     * @param Type\InputPeer|int|string|array|object $peer User
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getRecentLocations(
        int|string|array|object $peer,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getRecentLocations(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Send an [album or grouped media](https://core.telegram.org/api/files#albums-grouped-media)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendMultiMedia.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The destination chat
     * @param bool|null $silent Whether to send the album silently (no notification triggered)
     * @param bool|null $background Send in background?
     * @param bool|null $clear_draft Whether to clear [drafts](https://core.telegram.org/api/drafts)
     * @param bool|null $noforwards Only for bots, disallows forwarding and saving of the messages, even
     *     if the destination chat doesn't have [content
     *     protection](https://telegram.org/blog/protected-content-delete-by-date-and-more)
     *     enabled
     * @param bool|null $update_stickersets_order Whether to move used stickersets to top, [see here for
     *     more info on this flag
     *     »](https://core.telegram.org/api/stickers#recent-stickersets)
     * @param bool|null $invert_media If set, any eventual webpage preview will be shown on top of the
     *     message instead of at the bottom.
     * @param bool|null $allow_paid_floodskip Bots only: if set, allows sending up to 1000 messages per
     *     second, ignoring [broadcasting
     *     limits](https://core.telegram.org/bots/faq#how-can-i-message-all-of-my-bot-39s-subscribers-at-once)
     *     for a fee of 0.1 Telegram Stars per message. The relevant
     *     Stars will be withdrawn from the bot's balance.
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the message should be sent
     *     in reply to the specified message or story.
     * @param list<Type\InputSingleMedia>|null $multi_media The medias to send
     * @param int|null $schedule_date Scheduled message date for scheduled messages
     * @param Type\InputPeer|int|string|array|object|null $send_as Send this message as the specified
     *     peer
     * @param Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut Add the message to the
     *     specified [quick reply
     *     shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts),
     *     instead.
     * @param int|null $effect Specifies a [message effect »](https://core.telegram.org/api/effects) to
     *     use for the message.
     * @param int|null $allow_paid_stars For [paid messages
     *     »](https://core.telegram.org/api/paid-messages), specifies the
     *     amount of [Telegram Stars](https://core.telegram.org/api/stars)
     *     the user has agreed to pay in order to send the message.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendMultiMedia(
        int|string|array|object $peer,
        bool|null $silent = null,
        bool|null $background = null,
        bool|null $clear_draft = null,
        bool|null $noforwards = null,
        bool|null $update_stickersets_order = null,
        bool|null $invert_media = null,
        bool|null $allow_paid_floodskip = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        array|null $multi_media = null,
        int|null $schedule_date = null,
        int|string|array|object|null $send_as = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputQuickReplyShortcut|array|null $quick_reply_shortcut = null,
        int|null $effect = null,
        int|null $allow_paid_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($background !== null) {
            $_args['background'] = $background;
        }
        if ($clear_draft !== null) {
            $_args['clear_draft'] = $clear_draft;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($update_stickersets_order !== null) {
            $_args['update_stickersets_order'] = $update_stickersets_order;
        }
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($allow_paid_floodskip !== null) {
            $_args['allow_paid_floodskip'] = $allow_paid_floodskip;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($multi_media !== null) {
            $_args['multi_media'] = $multi_media;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }
        if ($quick_reply_shortcut !== null) {
            $_args['quick_reply_shortcut'] = $quick_reply_shortcut;
        }
        if ($effect !== null) {
            $_args['effect'] = $effect;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }

        return Hydrator::object($this->mp->messages->sendMultiMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Upload encrypted file and associate it to a secret chat (without actually sending it to the
     *     chat).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.uploadEncryptedFile.html
     *
     * @param Type\InputEncryptedChat|int|array|object $peer The secret chat to associate the file to
     * @param Type\InputEncryptedFile|string|array|object $file The file
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EncryptedFile
     */
    public function uploadEncryptedFile(
        int|array|object $peer,
        string|array|object $file,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedFile
    {
        $_args = ['peer' => $peer, 'file' => $file];

        return Hydrator::object($this->mp->messages->uploadEncryptedFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedFile::class);
    }

    /**
     * Search for stickersets
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.searchStickerSets.html
     *
     * @param bool|null $exclude_featured Exclude featured stickersets from results
     * @param string|null $q Query string
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FoundStickerSets
     */
    public function searchStickerSets(
        bool|null $exclude_featured = null,
        string|null $q = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickerSets
    {
        $_args = [];
        if ($exclude_featured !== null) {
            $_args['exclude_featured'] = $exclude_featured;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->searchStickerSets(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickerSets::class);
    }

    /**
     * Get message ranges for saving the user's chat history
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSplitRanges.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\MessageRange>
     */
    public function getSplitRanges(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->messages->getSplitRanges(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\MessageRange::class);
    }

    /**
     * Manually mark dialog as unread
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.markDialogUnread.html
     *
     * @param Type\InputDialogPeer|array $peer Dialog
     * @param bool|null $unread Mark as unread/read
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, must be equal to the ID
     *     of a
     *     [monoforum](https://core.telegram.org/api/monoforum),
     *     and will affect the monoforum
     *     topic passed in `peer`.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function markDialogUnread(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputDialogPeer|array $peer,
        bool|null $unread = null,
        int|string|array|object|null $parent_peer = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($unread !== null) {
            $_args['unread'] = $unread;
        }
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }

        return (bool) $this->mp->messages->markDialogUnread(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get dialogs manually marked as unread
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDialogUnreadMarks.html
     *
     * @param Type\InputPeer|int|string|array|object|null $parent_peer Can be equal to the ID of a
     *     monoforum, to fetch monoforum
     *     topics manually marked as unread.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\DialogPeer>
     */
    public function getDialogUnreadMarks(
        int|string|array|object|null $parent_peer = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }

        return Hydrator::list($this->mp->messages->getDialogUnreadMarks(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer::class);
    }

    /**
     * Clear all [drafts](https://core.telegram.org/api/drafts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.clearAllDrafts.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function clearAllDrafts(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->messages->clearAllDrafts(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Pin a message
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.updatePinnedMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where to pin the message
     * @param bool|null $silent Pin the message silently, without triggering a notification
     * @param bool|null $unpin Whether the message should unpinned or pinned
     * @param bool|null $pm_oneside Whether the message should only be pinned on the local side of a
     *     one-to-one chat
     * @param int|null $id The message to pin or unpin
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updatePinnedMessage(
        int|string|array|object $peer,
        bool|null $silent = null,
        bool|null $unpin = null,
        bool|null $pm_oneside = null,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($unpin !== null) {
            $_args['unpin'] = $unpin;
        }
        if ($pm_oneside !== null) {
            $_args['pm_oneside'] = $pm_oneside;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->updatePinnedMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Vote in a [poll](https://docs.madelineproto.xyz/API_docs/constructors/poll.html)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendVote.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat where the poll was sent
     * @param int|null $msg_id The message ID of the poll
     * @param list<string>|null $options The options that were chosen
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendVote(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array|null $options = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($options !== null) {
            $_args['options'] = $options;
        }

        return Hydrator::object($this->mp->messages->sendVote(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get poll results
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPollResults.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the poll was found
     * @param int|null $msg_id Message ID of poll message
     * @param int|null $poll_hash
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getPollResults(
        int|string|array|object $peer,
        int|null $msg_id = null,
        int|null $poll_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($poll_hash !== null) {
            $_args['poll_hash'] = $poll_hash;
        }

        return Hydrator::object($this->mp->messages->getPollResults(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get count of online users in a chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getOnlines.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ChatOnlines
     */
    public function getOnlines(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ChatOnlines
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->messages->getOnlines(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ChatOnlines::class);
    }

    /**
     * Edit the description of a [group/supergroup/channel](https://core.telegram.org/api/channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatAbout.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The
     *     [group/supergroup/channel](https://core.telegram.org/api/channel).
     * @param string|null $about The new description
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editChatAbout(
        int|string|array|object $peer,
        string|null $about = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($about !== null) {
            $_args['about'] = $about;
        }

        return (bool) $this->mp->messages->editChatAbout(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Edit the default banned rights of a
     *     [channel/supergroup/group](https://core.telegram.org/api/channel).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatDefaultBannedRights.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer
     * @param Type\ChatBannedRights|array $banned_rights The new global rights
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editChatDefaultBannedRights(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights|array $banned_rights,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'banned_rights' => $banned_rights];

        return Hydrator::object($this->mp->messages->editChatDefaultBannedRights(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get localized [emoji keywords »](https://core.telegram.org/api/custom-emoji#emoji-keywords).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiKeywords.html
     *
     * @param string|null $lang_code Language code
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiKeywordsDifference
     */
    public function getEmojiKeywords(
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeywordsDifference
    {
        $_args = [];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->messages->getEmojiKeywords(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeywordsDifference::class);
    }

    /**
     * Get changed [emoji keywords »](https://core.telegram.org/api/custom-emoji#emoji-keywords).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiKeywordsDifference.html
     *
     * @param string|null $lang_code Language code
     * @param int|null $from_version Previous stored emoji keyword list `version`
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiKeywordsDifference
     */
    public function getEmojiKeywordsDifference(
        string|null $lang_code = null,
        int|null $from_version = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeywordsDifference
    {
        $_args = [];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($from_version !== null) {
            $_args['from_version'] = $from_version;
        }

        return Hydrator::object($this->mp->messages->getEmojiKeywordsDifference(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeywordsDifference::class);
    }

    /**
     * Obtain a list of related languages that must be used when fetching [emoji keyword lists
     *     »](https://core.telegram.org/api/custom-emoji#emoji-keywords).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiKeywordsLanguages.html
     *
     * @param list<string>|null $lang_codes The user's language codes
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\EmojiLanguage>
     */
    public function getEmojiKeywordsLanguages(
        array|null $lang_codes = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($lang_codes !== null) {
            $_args['lang_codes'] = $lang_codes;
        }

        return Hydrator::list($this->mp->messages->getEmojiKeywordsLanguages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiLanguage::class);
    }

    /**
     * Returns an HTTP URL which can be used to automatically log in into translation platform and
     *     suggest new [emoji keywords »](https://core.telegram.org/api/custom-emoji#emoji-keywords).
     *     The URL will be valid for 30 seconds after generation.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiURL.html
     *
     * @param string|null $lang_code Language code for which the emoji keywords will be suggested
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiURL
     */
    public function getEmojiURL(
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiURL
    {
        $_args = [];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->messages->getEmojiURL(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiURL::class);
    }

    /**
     * Get the number of results that would be found by a
     *     [messages.search](https://docs.madelineproto.xyz/API_docs/methods/messages.search.html) call
     *     with the same parameters
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSearchCounters.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to search
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id Search within the [saved
     *     message dialog
     *     »](https://core.telegram.org/api/saved-messages)
     *     with this ID.
     * @param int|null $top_msg_id If set, consider only messages within the specified [forum
     *     topic](https://core.telegram.org/api/forum#forum-topics)
     * @param list<Type\MessagesFilter>|null $filters Search filters
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\Messages\SearchCounter>
     */
    public function getSearchCounters(
        int|string|array|object $peer,
        int|string|array|object|null $saved_peer_id = null,
        int|null $top_msg_id = null,
        array|null $filters = null,
        array $_extra = [],
    ): array
    {
        $_args = ['peer' => $peer];
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($filters !== null) {
            $_args['filters'] = $filters;
        }

        return Hydrator::list($this->mp->messages->getSearchCounters(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchCounter::class);
    }

    /**
     * Get more info about a Seamless Telegram Login authorization request, for more info [click
     *     here »](https://core.telegram.org/api/url-authorization)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestUrlAuth.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer Peer where the message is located
     * @param int|null $msg_id The message
     * @param int|null $button_id The ID of the button with the authorization request
     * @param string|null $url URL used for [link URL authorization, click here for more info
     *     »](https://core.telegram.org/api/url-authorization#link-url-authorization)
     * @param string|null $in_app_origin
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\UrlAuthResult
     */
    public function requestUrlAuth(
        int|string|array|object|null $peer = null,
        int|null $msg_id = null,
        int|null $button_id = null,
        string|null $url = null,
        string|null $in_app_origin = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($button_id !== null) {
            $_args['button_id'] = $button_id;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($in_app_origin !== null) {
            $_args['in_app_origin'] = $in_app_origin;
        }

        return Hydrator::object($this->mp->messages->requestUrlAuth(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult::class);
    }

    /**
     * Use this to accept a Seamless Telegram Login authorization request, for more info [click here
     *     »](https://core.telegram.org/api/url-authorization)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.acceptUrlAuth.html
     *
     * @param bool|null $write_allowed Set this flag to allow the bot to send messages to you (if
     *     requested)
     * @param bool|null $share_phone_number
     * @param Type\InputPeer|int|string|array|object|null $peer The location of the message
     * @param int|null $msg_id Message ID of the message with the login button
     * @param int|null $button_id ID of the login button
     * @param string|null $url URL used for [link URL authorization, click here for more info
     *     »](https://core.telegram.org/api/url-authorization#link-url-authorization)
     * @param string|null $match_code
     * @param Type\InputTonConnectOauthSession|array|null $tonconnect_session
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\UrlAuthResult
     */
    public function acceptUrlAuth(
        bool|null $write_allowed = null,
        bool|null $share_phone_number = null,
        int|string|array|object|null $peer = null,
        int|null $msg_id = null,
        int|null $button_id = null,
        string|null $url = null,
        string|null $match_code = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputTonConnectOauthSession|array|null $tonconnect_session = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult
    {
        $_args = [];
        if ($write_allowed !== null) {
            $_args['write_allowed'] = $write_allowed;
        }
        if ($share_phone_number !== null) {
            $_args['share_phone_number'] = $share_phone_number;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($button_id !== null) {
            $_args['button_id'] = $button_id;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($match_code !== null) {
            $_args['match_code'] = $match_code;
        }
        if ($tonconnect_session !== null) {
            $_args['tonconnect_session'] = $tonconnect_session;
        }

        return Hydrator::object($this->mp->messages->acceptUrlAuth(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult::class);
    }

    /**
     * Should be called after the user hides the [report spam/add as contact
     *     bar](https://core.telegram.org/api/action-bar) of a new chat, effectively prevents the user
     *     from executing the actions specified in the [action bar
     *     »](https://core.telegram.org/api/action-bar).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.hidePeerSettingsBar.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function hidePeerSettingsBar(
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->messages->hidePeerSettingsBar(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get scheduled messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getScheduledHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation). To generate
     *     the hash, populate the `ids` array with the `id`, `edit_date` (0 if
     *     unedited) and `date` (in this order) of the previously returned messages
     *     (in order, i.e. `ids = [id1, (edit_date1 ?? 0), date1, id2, (edit_date2 ??
     *     0), date2, ...]`).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getScheduledHistory(
        int|string|array|object $peer,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getScheduledHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Get scheduled messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getScheduledMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param list<int>|null $id IDs of scheduled messages
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getScheduledMessages(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getScheduledMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Send scheduled messages right away
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendScheduledMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param list<int>|null $id Scheduled message IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendScheduledMessages(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->sendScheduledMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Delete scheduled messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteScheduledMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param list<int>|null $id Scheduled message IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteScheduledMessages(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->deleteScheduledMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get poll results for non-anonymous polls
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPollVotes.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat where the poll was sent
     * @param int|null $id Message ID
     * @param string|null $option Get only results for the specified poll `option`
     * @param string|null $offset Offset for results, taken from the `next_offset` field of
     *     [messages.votesList](https://docs.madelineproto.xyz/API_docs/constructors/messages.votesList.html),
     *     initially an empty string. Note: if no more results are available, the
     *     method call will return an empty `next_offset`; thus, avoid providing
     *     the `next_offset` returned in
     *     [messages.votesList](https://docs.madelineproto.xyz/API_docs/constructors/messages.votesList.html)
     *     if it is empty, to avoid an infinite loop.
     * @param int|null $limit Number of results to return
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\VotesList
     */
    public function getPollVotes(
        int|string|array|object $peer,
        int|null $id = null,
        string|null $option = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\VotesList
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($option !== null) {
            $_args['option'] = $option;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getPollVotes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\VotesList::class);
    }

    /**
     * Apply changes to multiple stickersets
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleStickerSets.html
     *
     * @param bool|null $uninstall Uninstall the specified stickersets
     * @param bool|null $archive Archive the specified stickersets
     * @param bool|null $unarchive Unarchive the specified stickersets
     * @param list<Type\InputStickerSet>|null $stickersets Stickersets to act upon
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleStickerSets(
        bool|null $uninstall = null,
        bool|null $archive = null,
        bool|null $unarchive = null,
        array|null $stickersets = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($uninstall !== null) {
            $_args['uninstall'] = $uninstall;
        }
        if ($archive !== null) {
            $_args['archive'] = $archive;
        }
        if ($unarchive !== null) {
            $_args['unarchive'] = $unarchive;
        }
        if ($stickersets !== null) {
            $_args['stickersets'] = $stickersets;
        }

        return (bool) $this->mp->messages->toggleStickerSets(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get [folders](https://core.telegram.org/api/folders)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDialogFilters.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\DialogFilters
     */
    public function getDialogFilters(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DialogFilters
    {
        $_args = [];

        return Hydrator::object($this->mp->messages->getDialogFilters(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DialogFilters::class);
    }

    /**
     * Get [suggested folders](https://core.telegram.org/api/folders)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSuggestedDialogFilters.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\DialogFilterSuggested>
     */
    public function getSuggestedDialogFilters(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->messages->getSuggestedDialogFilters(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilterSuggested::class);
    }

    /**
     * Update [folder](https://core.telegram.org/api/folders)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.updateDialogFilter.html
     *
     * @param int|null $id [Folder](https://core.telegram.org/api/folders) ID
     * @param Type\DialogFilter|array|null $filter [Folder](https://core.telegram.org/api/folders) info
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateDialogFilter(
        int|null $id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter|array|null $filter = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($filter !== null) {
            $_args['filter'] = $filter;
        }

        return (bool) $this->mp->messages->updateDialogFilter(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reorder [folders](https://core.telegram.org/api/folders)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.updateDialogFiltersOrder.html
     *
     * @param list<int>|null $order New [folder](https://core.telegram.org/api/folders) order
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateDialogFiltersOrder(
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->messages->updateDialogFiltersOrder(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Method for fetching previously featured stickers
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getOldFeaturedStickers.html
     *
     * @param int|null $offset Offset
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FeaturedStickers
     */
    public function getOldFeaturedStickers(
        int|null $offset = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers
    {
        $_args = [];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getOldFeaturedStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers::class);
    }

    /**
     * Get messages in a reply thread
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getReplies.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param int|null $msg_id Message ID
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $offset_date [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $add_offset [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $max_id If a positive value was transferred, the method will return only messages
     *     with ID smaller than max_id
     * @param int|null $min_id If a positive value was transferred, the method will return only messages
     *     with ID bigger than min_id
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getReplies(
        int|string|array|object $peer,
        int|null $msg_id = null,
        int|null $offset_id = null,
        int|null $offset_date = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getReplies(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Get [discussion message](https://core.telegram.org/api/threads) from the [associated
     *     discussion group](https://core.telegram.org/api/discussion) of a channel to show it on top of
     *     the comment section, without actually joining the group
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDiscussionMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer [Channel
     *     ID](https://core.telegram.org/api/channel)
     * @param int|null $msg_id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\DiscussionMessage
     */
    public function getDiscussionMessage(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DiscussionMessage
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->getDiscussionMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DiscussionMessage::class);
    }

    /**
     * Mark a [thread](https://core.telegram.org/api/threads) as read
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readDiscussion.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Group ID
     * @param int|null $msg_id ID of message that started the thread
     * @param int|null $read_max_id ID up to which thread messages were read
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function readDiscussion(
        int|string|array|object $peer,
        int|null $msg_id = null,
        int|null $read_max_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($read_max_id !== null) {
            $_args['read_max_id'] = $read_max_id;
        }

        return (bool) $this->mp->messages->readDiscussion(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * [Unpin](https://core.telegram.org/api/pin) all pinned messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.unpinAllMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat where to unpin
     * @param int|null $top_msg_id [Forum topic](https://core.telegram.org/api/forum#forum-topics) where
     *     to unpin
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id If set, must be equal to the ID
     *     of a [monoforum
     *     topic](https://core.telegram.org/api/monoforum),
     *     and will unpin all messages
     *     pinned in the passed monoforum
     *     topic.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function unpinAllMessages(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        int|string|array|object|null $saved_peer_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }

        return Hydrator::object($this->mp->messages->unpinAllMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * Delete a [chat](https://core.telegram.org/api/channel)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteChat.html
     *
     * @param int|null $chat_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteChat(
        int|null $chat_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($chat_id !== null) {
            $_args['chat_id'] = $chat_id;
        }

        return (bool) $this->mp->messages->deleteChat(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete the entire phone call history.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deletePhoneCallHistory.html
     *
     * @param bool|null $revoke Whether to remove phone call history for participants as well
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedFoundMessages
     */
    public function deletePhoneCallHistory(
        bool|null $revoke = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedFoundMessages
    {
        $_args = [];
        if ($revoke !== null) {
            $_args['revoke'] = $revoke;
        }

        return Hydrator::object($this->mp->messages->deletePhoneCallHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedFoundMessages::class);
    }

    /**
     * Obtains information about a chat export file, generated by a foreign chat app, [click here
     *     for more info about imported chats »](https://core.telegram.org/api/import).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.checkHistoryImport.html
     *
     * @param string|null $import_head Beginning of the message file; up to 100 lines.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\HistoryImportParsed
     */
    public function checkHistoryImport(
        string|null $import_head = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HistoryImportParsed
    {
        $_args = [];
        if ($import_head !== null) {
            $_args['import_head'] = $import_head;
        }

        return Hydrator::object($this->mp->messages->checkHistoryImport(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HistoryImportParsed::class);
    }

    /**
     * Import chat history from a foreign chat app into a specific Telegram chat, [click here for
     *     more info about imported chats »](https://core.telegram.org/api/import).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.initHistoryImport.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The Telegram chat where the [history should
     *     be
     *     imported](https://core.telegram.org/api/import).
     * @param Type\InputFile|string|array|object $file File with messages to import.
     * @param int|null $media_count Number of media files associated with the chat that will be uploaded
     *     using
     *     [messages.uploadImportedMedia](https://docs.madelineproto.xyz/API_docs/methods/messages.uploadImportedMedia.html).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\HistoryImport
     */
    public function initHistoryImport(
        int|string|array|object $peer,
        string|array|object $file,
        int|null $media_count = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HistoryImport
    {
        $_args = ['peer' => $peer, 'file' => $file];
        if ($media_count !== null) {
            $_args['media_count'] = $media_count;
        }

        return Hydrator::object($this->mp->messages->initHistoryImport(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HistoryImport::class);
    }

    /**
     * Upload a media file associated with an [imported chat, click here for more info
     *     »](https://core.telegram.org/api/import).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.uploadImportedMedia.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The Telegram chat where the media will be
     *     imported
     * @param Type\InputMedia|array|object $media Media metadata
     * @param int|null $import_id Identifier of a [history import
     *     session](https://core.telegram.org/api/import), returned by
     *     [messages.initHistoryImport](https://docs.madelineproto.xyz/API_docs/methods/messages.initHistoryImport.html)
     * @param string|null $file_name File name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\MessageMedia
     */
    public function uploadImportedMedia(
        int|string|array|object $peer,
        array|object $media,
        int|null $import_id = null,
        string|null $file_name = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
    {
        $_args = ['peer' => $peer, 'media' => $media];
        if ($import_id !== null) {
            $_args['import_id'] = $import_id;
        }
        if ($file_name !== null) {
            $_args['file_name'] = $file_name;
        }

        return Hydrator::object($this->mp->messages->uploadImportedMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class);
    }

    /**
     * Complete the [history import process](https://core.telegram.org/api/import), importing all
     *     messages into the chat.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.startHistoryImport.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The Telegram chat where the messages should
     *     be [imported, click here for more info
     *     »](https://core.telegram.org/api/import)
     * @param int|null $import_id Identifier of a history import session, returned by
     *     [messages.initHistoryImport](https://docs.madelineproto.xyz/API_docs/methods/messages.initHistoryImport.html).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function startHistoryImport(
        int|string|array|object $peer,
        int|null $import_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($import_id !== null) {
            $_args['import_id'] = $import_id;
        }

        return (bool) $this->mp->messages->startHistoryImport(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get info about the chat invites of a specific chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getExportedChatInvites.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param Type\InputUser|int|string|array|object $admin_id Whether to only fetch chat invites from
     *     this admin
     * @param bool|null $revoked Whether to fetch revoked chat invites
     * @param int|null $offset_date [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param string|null $offset_link [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ExportedChatInvites
     */
    public function getExportedChatInvites(
        int|string|array|object $peer,
        int|string|array|object $admin_id,
        bool|null $revoked = null,
        int|null $offset_date = null,
        string|null $offset_link = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvites
    {
        $_args = ['peer' => $peer, 'admin_id' => $admin_id];
        if ($revoked !== null) {
            $_args['revoked'] = $revoked;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($offset_link !== null) {
            $_args['offset_link'] = $offset_link;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getExportedChatInvites(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvites::class);
    }

    /**
     * Get info about a chat invite
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getExportedChatInvite.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param string|null $link Invite link
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ExportedChatInvite
     */
    public function getExportedChatInvite(
        int|string|array|object $peer,
        string|null $link = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvite
    {
        $_args = ['peer' => $peer];
        if ($link !== null) {
            $_args['link'] = $link;
        }

        return Hydrator::object($this->mp->messages->getExportedChatInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvite::class);
    }

    /**
     * Edit an exported chat invite
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editExportedChatInvite.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param bool|null $revoked Whether to revoke the chat invite
     * @param string|null $link Invite link
     * @param int|null $expire_date New expiration date
     * @param int|null $usage_limit Maximum number of users that can join using this link
     * @param bool|null $request_needed Whether admin confirmation is required before admitting each
     *     separate user into the chat
     * @param string|null $title Description of the invite link, visible only to administrators
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ExportedChatInvite
     */
    public function editExportedChatInvite(
        int|string|array|object $peer,
        bool|null $revoked = null,
        string|null $link = null,
        int|null $expire_date = null,
        int|null $usage_limit = null,
        bool|null $request_needed = null,
        string|null $title = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvite
    {
        $_args = ['peer' => $peer];
        if ($revoked !== null) {
            $_args['revoked'] = $revoked;
        }
        if ($link !== null) {
            $_args['link'] = $link;
        }
        if ($expire_date !== null) {
            $_args['expire_date'] = $expire_date;
        }
        if ($usage_limit !== null) {
            $_args['usage_limit'] = $usage_limit;
        }
        if ($request_needed !== null) {
            $_args['request_needed'] = $request_needed;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return Hydrator::object($this->mp->messages->editExportedChatInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvite::class);
    }

    /**
     * Delete all revoked chat invites
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteRevokedExportedChatInvites.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param Type\InputUser|int|string|array|object $admin_id ID of the admin that originally generated
     *     the revoked chat invites
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteRevokedExportedChatInvites(
        int|string|array|object $peer,
        int|string|array|object $admin_id,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'admin_id' => $admin_id];

        return (bool) $this->mp->messages->deleteRevokedExportedChatInvites(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete a chat invite
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteExportedChatInvite.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param string|null $link Invite link
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteExportedChatInvite(
        int|string|array|object $peer,
        string|null $link = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($link !== null) {
            $_args['link'] = $link;
        }

        return (bool) $this->mp->messages->deleteExportedChatInvite(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get info about chat invites generated by admins.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAdminsWithInvites.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ChatAdminsWithInvites
     */
    public function getAdminsWithInvites(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatAdminsWithInvites
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->messages->getAdminsWithInvites(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatAdminsWithInvites::class);
    }

    /**
     * Get info about the users that joined the chat using a specific chat invite
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getChatInviteImporters.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Chat
     * @param Type\InputUser|int|string|array|object $offset_user User ID for
     *     [pagination](https://core.telegram.org/api/offsets):
     *     if set, `offset_date` must also be
     *     set.
     * @param bool|null $requested If set, only returns info about users with pending [join requests
     *     »](https://core.telegram.org/api/invites#join-requests)
     * @param bool|null $subscription_expired Set this flag if the link is a [Telegram Star subscription
     *     link
     *     »](https://core.telegram.org/api/stars#star-subscriptions)
     *     and only members with already expired subscription must be
     *     returned.
     * @param string|null $link Invite link
     * @param string|null $q Search for a user in the pending [join requests
     *     »](https://core.telegram.org/api/invites#join-requests) list: only
     *     available when the `requested` flag is set, cannot be used together with a
     *     specific `link`.
     * @param int|null $offset_date [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ChatInviteImporters
     */
    public function getChatInviteImporters(
        int|string|array|object $peer,
        int|string|array|object $offset_user,
        bool|null $requested = null,
        bool|null $subscription_expired = null,
        string|null $link = null,
        string|null $q = null,
        int|null $offset_date = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteImporters
    {
        $_args = ['peer' => $peer, 'offset_user' => $offset_user];
        if ($requested !== null) {
            $_args['requested'] = $requested;
        }
        if ($subscription_expired !== null) {
            $_args['subscription_expired'] = $subscription_expired;
        }
        if ($link !== null) {
            $_args['link'] = $link;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getChatInviteImporters(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteImporters::class);
    }

    /**
     * Set maximum Time-To-Live of all messages in the specified chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setHistoryTTL.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The dialog
     * @param int|null $period Automatically delete all messages sent in the chat after this many
     *     seconds
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setHistoryTTL(
        int|string|array|object $peer,
        int|null $period = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($period !== null) {
            $_args['period'] = $period;
        }

        return Hydrator::object($this->mp->messages->setHistoryTTL(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Check whether chat history exported from another chat app can be [imported into a specific
     *     Telegram chat, click here for more info »](https://core.telegram.org/api/import).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.checkHistoryImportPeer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat where we want to [import history
     *     »](https://core.telegram.org/api/import).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\CheckedHistoryImportPeer
     */
    public function checkHistoryImportPeer(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\CheckedHistoryImportPeer
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->messages->checkHistoryImportPeer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\CheckedHistoryImportPeer::class);
    }

    /**
     * Change the chat theme of a certain chat, see [here
     *     »](https://core.telegram.org/api/themes#chat-themes) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setChatTheme.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Private chat where to change theme
     * @param Type\InputChatTheme|array $theme The theme to set.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setChatTheme(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputChatTheme|array $theme,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'theme' => $theme];

        return Hydrator::object($this->mp->messages->setChatTheme(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get which users read a specific message: only available for groups and supergroups with less
     *     than [`chat_read_mark_size_threshold`
     *     members](https://core.telegram.org/api/config#chat-read-mark-size-threshold), read receipts
     *     will be stored for [`chat_read_mark_expire_period` seconds after the message was
     *     sent](https://core.telegram.org/api/config#chat-read-mark-expire-period), see [client
     *     configuration for more info »](https://core.telegram.org/api/config#client-configuration).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMessageReadParticipants.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Dialog
     * @param int|null $msg_id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\ReadParticipantDate>
     */
    public function getMessageReadParticipants(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): array
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::list($this->mp->messages->getMessageReadParticipants(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReadParticipantDate::class);
    }

    /**
     * Returns information about the next messages of the specified type in the chat split by days.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSearchResultsCalendar.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to search
     * @param Type\MessagesFilter|array $filter Message filter,
     *     [inputMessagesFilterEmpty](https://docs.madelineproto.xyz/API_docs/constructors/inputMessagesFilterEmpty.html),
     *     [inputMessagesFilterMyMentions](https://docs.madelineproto.xyz/API_docs/constructors/inputMessagesFilterMyMentions.html)
     *     filters are not supported by this method.
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id Search within the [saved
     *     message dialog
     *     »](https://core.telegram.org/api/saved-messages)
     *     with this ID.
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $offset_date [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SearchResultsCalendar
     */
    public function getSearchResultsCalendar(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter|array $filter,
        int|string|array|object|null $saved_peer_id = null,
        int|null $offset_id = null,
        int|null $offset_date = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchResultsCalendar
    {
        $_args = ['peer' => $peer, 'filter' => $filter];
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }

        return Hydrator::object($this->mp->messages->getSearchResultsCalendar(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchResultsCalendar::class);
    }

    /**
     * Returns sparse positions of messages of the specified type in the chat to be used for shared
     *     media scroll implementation.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSearchResultsPositions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to search
     * @param Type\MessagesFilter|array $filter Message filter,
     *     [inputMessagesFilterEmpty](https://docs.madelineproto.xyz/API_docs/constructors/inputMessagesFilterEmpty.html),
     *     [inputMessagesFilterMyMentions](https://docs.madelineproto.xyz/API_docs/constructors/inputMessagesFilterMyMentions.html)
     *     filters are not supported by this method.
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id Search within the [saved
     *     message dialog
     *     »](https://core.telegram.org/api/saved-messages)
     *     with this ID.
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SearchResultsPositions
     */
    public function getSearchResultsPositions(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter|array $filter,
        int|string|array|object|null $saved_peer_id = null,
        int|null $offset_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchResultsPositions
    {
        $_args = ['peer' => $peer, 'filter' => $filter];
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getSearchResultsPositions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchResultsPositions::class);
    }

    /**
     * Dismiss or approve a chat [join request](https://core.telegram.org/api/invites#join-requests)
     *     related to a specific chat or channel.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.hideChatJoinRequest.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat or channel
     * @param Type\InputUser|int|string|array|object $user_id The user whose [join request
     *     »](https://core.telegram.org/api/invites#join-requests)
     *     should be dismissed or approved
     * @param bool|null $approved Whether to dismiss or approve the chat [join request
     *     »](https://core.telegram.org/api/invites#join-requests)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function hideChatJoinRequest(
        int|string|array|object $peer,
        int|string|array|object $user_id,
        bool|null $approved = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'user_id' => $user_id];
        if ($approved !== null) {
            $_args['approved'] = $approved;
        }

        return Hydrator::object($this->mp->messages->hideChatJoinRequest(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Dismiss or approve all [join requests](https://core.telegram.org/api/invites#join-requests)
     *     related to a specific chat or channel.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.hideAllChatJoinRequests.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat or channel
     * @param bool|null $approved Whether to dismiss or approve all chat [join requests
     *     »](https://core.telegram.org/api/invites#join-requests)
     * @param string|null $link Only dismiss or approve [join requests
     *     »](https://core.telegram.org/api/invites#join-requests) initiated using
     *     this invite link
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function hideAllChatJoinRequests(
        int|string|array|object $peer,
        bool|null $approved = null,
        string|null $link = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($approved !== null) {
            $_args['approved'] = $approved;
        }
        if ($link !== null) {
            $_args['link'] = $link;
        }

        return Hydrator::object($this->mp->messages->hideAllChatJoinRequests(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Enable or disable [content
     *     protection](https://telegram.org/blog/protected-content-delete-by-date-and-more) on a channel
     *     or chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleNoForwards.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The chat or channel
     * @param bool|null $enabled Enable or disable content protection
     * @param int|null $request_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleNoForwards(
        int|string|array|object $peer,
        bool|null $enabled = null,
        int|null $request_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }
        if ($request_msg_id !== null) {
            $_args['request_msg_id'] = $request_msg_id;
        }

        return Hydrator::object($this->mp->messages->toggleNoForwards(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Change the default peer that should be used when sending messages, reactions, poll votes to a
     *     specific group
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.saveDefaultSendAs.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Group
     * @param Type\InputPeer|int|string|array|object $send_as The default peer that should be used when
     *     sending messages to the group
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveDefaultSendAs(
        int|string|array|object $peer,
        int|string|array|object $send_as,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'send_as' => $send_as];

        return (bool) $this->mp->messages->saveDefaultSendAs(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * React to message.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendReaction.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param bool|null $big Whether a bigger and longer reaction should be shown
     * @param bool|null $add_to_recent Whether to add this reaction to the [recent reactions list
     *     »](https://core.telegram.org/api/reactions#recent-reactions).
     * @param int|null $msg_id Message ID to react to
     * @param list<Type\Reaction>|null $reaction A list of reactions (doesn't accept
     *     [reactionPaid](https://docs.madelineproto.xyz/API_docs/constructors/reactionPaid.html)
     *     constructors, use
     *     [messages.sendPaidReaction](https://docs.madelineproto.xyz/API_docs/methods/messages.sendPaidReaction.html)
     *     to send paid reactions, instead).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendReaction(
        int|string|array|object $peer,
        bool|null $big = null,
        bool|null $add_to_recent = null,
        int|null $msg_id = null,
        array|null $reaction = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($big !== null) {
            $_args['big'] = $big;
        }
        if ($add_to_recent !== null) {
            $_args['add_to_recent'] = $add_to_recent;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($reaction !== null) {
            $_args['reaction'] = $reaction;
        }

        return Hydrator::object($this->mp->messages->sendReaction(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get [message reactions »](https://core.telegram.org/api/reactions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMessagesReactions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param list<int>|null $id Message IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getMessagesReactions(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getMessagesReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get [message reaction](https://core.telegram.org/api/reactions) list, along with the sender
     *     of each reaction.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMessageReactionsList.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param int|null $id Message ID
     * @param Type\Reaction|array|null $reaction Get only reactions of this type
     * @param string|null $offset Offset for pagination (taken from the `next_offset` field of the
     *     returned
     *     [messages.MessageReactionsList](https://docs.madelineproto.xyz/API_docs/types/messages.MessageReactionsList.html));
     *     empty in the first request.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\MessageReactionsList
     */
    public function getMessageReactionsList(
        int|string|array|object $peer,
        int|null $id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\Reaction|array|null $reaction = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageReactionsList
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($reaction !== null) {
            $_args['reaction'] = $reaction;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getMessageReactionsList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageReactionsList::class);
    }

    /**
     * Change the set of [message reactions »](https://core.telegram.org/api/reactions) that can be
     *     used in a certain group, supergroup or channel
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setChatAvailableReactions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Group where to apply changes
     * @param Type\ChatReactions|array $available_reactions Allowed reaction emojis
     * @param int|null $reactions_limit This flag may be used to impose a custom limit of unique
     *     reactions (i.e. a customizable version of
     *     [appConfig.reactions_uniq_max](https://core.telegram.org/api/config#reactions-uniq-max));
     *     this field and the other info set by the method will then be
     *     available to users in
     *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
     *     and
     *     [chatFull](https://docs.madelineproto.xyz/API_docs/constructors/chatFull.html).
     *     If this flag is not set, the previously configured
     *     `reactions_limit` will not be altered.
     * @param bool|null $paid_enabled If this flag is set and a
     *     [Bool](https://docs.madelineproto.xyz/API_docs/types/Bool.html) is
     *     passed, the method will enable or disable [paid message reactions
     *     »](https://core.telegram.org/api/reactions#paid-reactions). If
     *     this flag is not set, the previously stored setting will not be
     *     changed.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setChatAvailableReactions(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions|array $available_reactions,
        int|null $reactions_limit = null,
        bool|null $paid_enabled = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'available_reactions' => $available_reactions];
        if ($reactions_limit !== null) {
            $_args['reactions_limit'] = $reactions_limit;
        }
        if ($paid_enabled !== null) {
            $_args['paid_enabled'] = $paid_enabled;
        }

        return Hydrator::object($this->mp->messages->setChatAvailableReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtain available [message reactions »](https://core.telegram.org/api/reactions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAvailableReactions.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AvailableReactions
     */
    public function getAvailableReactions(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableReactions
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getAvailableReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableReactions::class);
    }

    /**
     * Change default emoji reaction to use in the quick reaction menu: the value is synced across
     *     devices and can be fetched using [help.getConfig, `reactions_default`
     *     field](https://docs.madelineproto.xyz/API_docs/methods/help.getConfig.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setDefaultReaction.html
     *
     * @param Type\Reaction|array $reaction New emoji reaction
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setDefaultReaction(
        \Bazzastyle\BazzaUserBot\Tl\Type\Reaction|array $reaction,
        array $_extra = [],
    ): bool
    {
        $_args = ['reaction' => $reaction];

        return (bool) $this->mp->messages->setDefaultReaction(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Translate a given text.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.translateText.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer If the text is a chat message, the peer
     *     ID
     * @param list<int>|null $id A list of message IDs to translate
     * @param list<Type\TextWithEntities>|null $text A list of styled messages to translate
     * @param string|null $to_lang Two-letter ISO 639-1 language code of the language to which the
     *     message is translated
     * @param string|null $tone
     * @param string|null $ref
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\TranslatedText
     */
    public function translateText(
        int|string|array|object|null $peer = null,
        array|null $id = null,
        array|null $text = null,
        string|null $to_lang = null,
        string|null $tone = null,
        string|null $ref = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedText
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($text !== null) {
            $_args['text'] = $text;
        }
        if ($to_lang !== null) {
            $_args['to_lang'] = $to_lang;
        }
        if ($tone !== null) {
            $_args['tone'] = $tone;
        }
        if ($ref !== null) {
            $_args['ref'] = $ref;
        }

        return Hydrator::object($this->mp->messages->translateText(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedText::class);
    }

    /**
     * Get unread reactions to messages you sent
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getUnreadReactions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param int|null $top_msg_id If set, considers only reactions to messages within the specified
     *     [forum topic](https://core.telegram.org/api/forum#forum-topics)
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id If set, must be equal to the ID
     *     of a [monoforum
     *     topic](https://core.telegram.org/api/monoforum):
     *     will affect that topic in the
     *     monoforum passed in `peer`.
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $add_offset [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $max_id Only return reactions for messages up until this message ID
     * @param int|null $min_id Only return reactions for messages starting from this message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getUnreadReactions(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        int|string|array|object|null $saved_peer_id = null,
        int|null $offset_id = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }

        return Hydrator::object($this->mp->messages->getUnreadReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Mark [message reactions »](https://core.telegram.org/api/reactions) as read
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readReactions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer
     * @param int|null $top_msg_id Mark as read only reactions to messages within the specified [forum
     *     topic](https://core.telegram.org/api/forum#forum-topics)
     * @param Type\InputPeer|int|string|array|object|null $saved_peer_id If set, must be equal to the ID
     *     of a [monoforum
     *     topic](https://core.telegram.org/api/monoforum):
     *     will affect that topic in the
     *     monoforum passed in `peer`.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function readReactions(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        int|string|array|object|null $saved_peer_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($saved_peer_id !== null) {
            $_args['saved_peer_id'] = $saved_peer_id;
        }

        return Hydrator::object($this->mp->messages->readReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * View and search recently sent media.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.searchSentMedia.html
     *
     * @param Type\MessagesFilter|array $filter Message filter
     * @param string|null $q Optional search query
     * @param int|null $limit Maximum number of results to return (max 100).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function searchSentMedia(
        \Bazzastyle\BazzaUserBot\Tl\Type\MessagesFilter|array $filter,
        string|null $q = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['filter' => $filter];
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->searchSentMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Returns installed attachment menu [bot mini apps
     *     »](https://core.telegram.org/api/bots/attach)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAttachMenuBots.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\AttachMenuBots
     */
    public function getAttachMenuBots(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBots
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getAttachMenuBots(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBots::class);
    }

    /**
     * Returns attachment menu entry for a [bot mini app that can be launched from the attachment
     *     menu »](https://core.telegram.org/api/bots/attach)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAttachMenuBot.html
     *
     * @param Type\InputUser|int|string|array|object $bot Bot ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\AttachMenuBotsBot
     */
    public function getAttachMenuBot(
        int|string|array|object $bot,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotsBot
    {
        $_args = ['bot' => $bot];

        return Hydrator::object($this->mp->messages->getAttachMenuBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\AttachMenuBotsBot::class);
    }

    /**
     * Enable or disable [web bot attachment menu »](https://core.telegram.org/api/bots/attach)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleBotInAttachMenu.html
     *
     * @param Type\InputUser|int|string|array|object $bot Bot ID
     * @param bool|null $write_allowed Whether the user authorizes the bot to write messages to them, if
     *     requested by
     *     [attachMenuBot](https://docs.madelineproto.xyz/API_docs/constructors/attachMenuBot.html).`request_write_access`
     * @param bool|null $enabled Toggle
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleBotInAttachMenu(
        int|string|array|object $bot,
        bool|null $write_allowed = null,
        bool|null $enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($write_allowed !== null) {
            $_args['write_allowed'] = $write_allowed;
        }
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return (bool) $this->mp->messages->toggleBotInAttachMenu(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Open a [bot mini app](https://core.telegram.org/bots/webapps), sending over user information
     *     after user confirmation.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestWebView.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Dialog where the web app is being opened, and
     *     where the resulting message will be sent (see
     *     the [docs for more info
     *     »](https://core.telegram.org/api/bots/webapps)).
     * @param Type\InputUser|int|string|array|object $bot Bot that owns the [web
     *     app](https://core.telegram.org/api/bots/webapps)
     * @param bool|null $from_bot_menu Whether the webview was opened by clicking on the bot's [menu
     *     button »](https://core.telegram.org/api/bots/menu).
     * @param bool|null $silent Whether the inline message that will be sent by the bot on behalf of the
     *     user once the web app interaction is
     *     [terminated](https://docs.madelineproto.xyz/API_docs/methods/messages.sendWebViewResultMessage.html)
     *     should be sent silently (no notifications for the receivers).
     * @param bool|null $compact If set, requests to open the mini app in compact mode (as opposed to
     *     normal or fullscreen mode). Must be set if the `mode` parameter of the
     *     [attachment menu deep
     *     link](https://core.telegram.org/api/links#bot-attachment-or-side-menu-links)
     *     is equal to `compact`.
     * @param bool|null $fullscreen If set, requests to open the mini app in fullscreen mode (as opposed
     *     to normal or compact mode). Must be set if the `mode` parameter of
     *     the [attachment menu deep
     *     link](https://core.telegram.org/api/links#bot-attachment-or-side-menu-links)
     *     is equal to `fullscreen`.
     * @param string|null $url [Web app URL](https://core.telegram.org/api/bots/webapps)
     * @param string|null $start_param If the web app was opened from the attachment menu using a
     *     [attachment menu deep
     *     link](https://core.telegram.org/api/links#bot-attachment-or-side-menu-links),
     *     `start_param` should contain the `data` from the `startattach`
     *     parameter.
     * @param Type\DataJSON|array|null $theme_params [Theme parameters
     *     »](https://core.telegram.org/api/bots/webapps#theme-parameters)
     * @param string|null $platform Short name of the application; 0-64 English letters, digits, and
     *     underscores
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the inline message that will
     *     be sent by the bot on behalf of the user once the
     *     web app interaction is
     *     [terminated](https://docs.madelineproto.xyz/API_docs/methods/messages.sendWebViewResultMessage.html)
     *     should be sent in reply to the specified message or
     *     story.
     * @param Type\InputPeer|int|string|array|object|null $send_as Open the web app as the specified
     *     peer, sending the resulting the
     *     message as the specified peer.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WebViewResult
     */
    public function requestWebView(
        int|string|array|object $peer,
        int|string|array|object $bot,
        bool|null $from_bot_menu = null,
        bool|null $silent = null,
        bool|null $compact = null,
        bool|null $fullscreen = null,
        string|null $url = null,
        string|null $start_param = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $theme_params = null,
        string|null $platform = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        int|string|array|object|null $send_as = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult
    {
        $_args = ['peer' => $peer, 'bot' => $bot];
        if ($from_bot_menu !== null) {
            $_args['from_bot_menu'] = $from_bot_menu;
        }
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($compact !== null) {
            $_args['compact'] = $compact;
        }
        if ($fullscreen !== null) {
            $_args['fullscreen'] = $fullscreen;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($start_param !== null) {
            $_args['start_param'] = $start_param;
        }
        if ($theme_params !== null) {
            $_args['theme_params'] = $theme_params;
        }
        if ($platform !== null) {
            $_args['platform'] = $platform;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }

        return Hydrator::object($this->mp->messages->requestWebView(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult::class);
    }

    /**
     * Indicate to the server (from the user side) that the user is still using a web app.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.prolongWebView.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Dialog where the web app was opened.
     * @param Type\InputUser|int|string|array|object $bot Bot that owns the [web
     *     app](https://core.telegram.org/api/bots/webapps)
     * @param bool|null $silent Whether the inline message that will be sent by the bot on behalf of the
     *     user once the web app interaction is
     *     [terminated](https://docs.madelineproto.xyz/API_docs/methods/messages.sendWebViewResultMessage.html)
     *     should be sent silently (no notifications for the receivers).
     * @param int|null $query_id Web app interaction ID obtained from
     *     [messages.requestWebView](https://docs.madelineproto.xyz/API_docs/methods/messages.requestWebView.html)
     * @param Type\InputReplyTo|array|null $reply_to If set, indicates that the inline message that will
     *     be sent by the bot on behalf of the user once the
     *     web app interaction is
     *     [terminated](https://docs.madelineproto.xyz/API_docs/methods/messages.sendWebViewResultMessage.html)
     *     should be sent in reply to the specified message or
     *     story.
     * @param Type\InputPeer|int|string|array|object|null $send_as Open the web app as the specified
     *     peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function prolongWebView(
        int|string|array|object $peer,
        int|string|array|object $bot,
        bool|null $silent = null,
        int|null $query_id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        int|string|array|object|null $send_as = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'bot' => $bot];
        if ($silent !== null) {
            $_args['silent'] = $silent;
        }
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }

        return (bool) $this->mp->messages->prolongWebView(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Open a [bot mini app](https://core.telegram.org/api/bots/webapps).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestSimpleWebView.html
     *
     * @param Type\InputUser|int|string|array|object $bot Bot that owns the mini app
     * @param bool|null $from_switch_webview Whether the webapp was opened by clicking on the
     *     `switch_webview` button shown on top of the inline results
     *     list returned by
     *     [messages.getInlineBotResults](https://docs.madelineproto.xyz/API_docs/methods/messages.getInlineBotResults.html).
     * @param bool|null $from_side_menu Set this flag if opening the Mini App from the installed [side
     *     menu entry »](https://core.telegram.org/api/bots/attach).
     * @param bool|null $compact Deprecated.
     * @param bool|null $fullscreen Requests to open the app in fullscreen mode.
     * @param string|null $url Web app URL, if opening from a keyboard button or inline result
     * @param string|null $start_param Deprecated.
     * @param Type\DataJSON|array|null $theme_params [Theme parameters
     *     »](https://core.telegram.org/api/bots/webapps#theme-parameters)
     * @param string|null $platform Short name of the application; 0-64 English letters, digits, and
     *     underscores
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WebViewResult
     */
    public function requestSimpleWebView(
        int|string|array|object $bot,
        bool|null $from_switch_webview = null,
        bool|null $from_side_menu = null,
        bool|null $compact = null,
        bool|null $fullscreen = null,
        string|null $url = null,
        string|null $start_param = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $theme_params = null,
        string|null $platform = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult
    {
        $_args = ['bot' => $bot];
        if ($from_switch_webview !== null) {
            $_args['from_switch_webview'] = $from_switch_webview;
        }
        if ($from_side_menu !== null) {
            $_args['from_side_menu'] = $from_side_menu;
        }
        if ($compact !== null) {
            $_args['compact'] = $compact;
        }
        if ($fullscreen !== null) {
            $_args['fullscreen'] = $fullscreen;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($start_param !== null) {
            $_args['start_param'] = $start_param;
        }
        if ($theme_params !== null) {
            $_args['theme_params'] = $theme_params;
        }
        if ($platform !== null) {
            $_args['platform'] = $platform;
        }

        return Hydrator::object($this->mp->messages->requestSimpleWebView(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult::class);
    }

    /**
     * Terminate webview interaction started with
     *     [messages.requestWebView](https://docs.madelineproto.xyz/API_docs/methods/messages.requestWebView.html),
     *     sending the specified message to the chat on behalf of the user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendWebViewResultMessage.html
     *
     * @param Type\InputBotInlineResult|array $result Message to send
     * @param string|null $bot_query_id Webview interaction ID obtained from
     *     [messages.requestWebView](https://docs.madelineproto.xyz/API_docs/methods/messages.requestWebView.html)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WebViewMessageSent
     */
    public function sendWebViewResultMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult|array $result,
        string|null $bot_query_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WebViewMessageSent
    {
        $_args = ['result' => $result];
        if ($bot_query_id !== null) {
            $_args['bot_query_id'] = $bot_query_id;
        }

        return Hydrator::object($this->mp->messages->sendWebViewResultMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WebViewMessageSent::class);
    }

    /**
     * Used by the user to relay data from an opened [reply keyboard bot mini
     *     app](https://core.telegram.org/api/bots/webapps) to the bot that owns it.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendWebViewData.html
     *
     * @param Type\InputUser|int|string|array|object $bot Bot that owns the web app
     * @param string|null $button_text Text of the
     *     [keyboardButtonSimpleWebView](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonSimpleWebView.html)
     *     that was pressed to open the web app.
     * @param string|null $data Data to relay to the bot, obtained from a [`web_app_data_send` JS
     *     event](https://core.telegram.org/api/web-events#web-app-data-send).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendWebViewData(
        int|string|array|object $bot,
        string|null $button_text = null,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['bot' => $bot];
        if ($button_text !== null) {
            $_args['button_text'] = $button_text;
        }
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->messages->sendWebViewData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * [Transcribe voice message](https://core.telegram.org/api/transcribe)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.transcribeAudio.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer ID where the voice message was sent
     * @param int|null $msg_id Voice message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\TranscribedAudio
     */
    public function transcribeAudio(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranscribedAudio
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->transcribeAudio(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranscribedAudio::class);
    }

    /**
     * Rate [transcribed voice message](https://core.telegram.org/api/transcribe)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.rateTranscribedAudio.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the voice message was sent
     * @param int|null $msg_id Message ID
     * @param int|null $transcription_id Transcription ID
     * @param bool|null $good Whether the transcription was correct
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function rateTranscribedAudio(
        int|string|array|object $peer,
        int|null $msg_id = null,
        int|null $transcription_id = null,
        bool|null $good = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($transcription_id !== null) {
            $_args['transcription_id'] = $transcription_id;
        }
        if ($good !== null) {
            $_args['good'] = $good;
        }

        return (bool) $this->mp->messages->rateTranscribedAudio(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch [custom emoji stickers »](https://core.telegram.org/api/custom-emoji).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getCustomEmojiDocuments.html
     *
     * @param list<int>|null $document_id [Custom emoji](https://core.telegram.org/api/custom-emoji) IDs
     *     from a
     *     [messageEntityCustomEmoji](https://docs.madelineproto.xyz/API_docs/constructors/messageEntityCustomEmoji.html).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\Document>
     */
    public function getCustomEmojiDocuments(
        array|null $document_id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($document_id !== null) {
            $_args['document_id'] = $document_id;
        }

        return Hydrator::list($this->mp->messages->getCustomEmojiDocuments(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Document::class);
    }

    /**
     * Gets the list of currently installed [custom emoji
     *     stickersets](https://core.telegram.org/api/custom-emoji).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiStickers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AllStickers
     */
    public function getEmojiStickers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getEmojiStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers::class);
    }

    /**
     * Gets featured custom emoji stickersets.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getFeaturedEmojiStickers.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FeaturedStickers
     */
    public function getFeaturedEmojiStickers(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getFeaturedEmojiStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FeaturedStickers::class);
    }

    /**
     * Report a [message reaction](https://core.telegram.org/api/reactions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportReaction.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the message was sent
     * @param Type\InputPeer|int|string|array|object $reaction_peer Peer that sent the reaction
     * @param int|null $id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportReaction(
        int|string|array|object $peer,
        int|string|array|object $reaction_peer,
        int|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'reaction_peer' => $reaction_peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->messages->reportReaction(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Got popular [message reactions](https://core.telegram.org/api/reactions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getTopReactions.html
     *
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Reactions
     */
    public function getTopReactions(
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions
    {
        $_args = [];
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getTopReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions::class);
    }

    /**
     * Get recently used [message reactions](https://core.telegram.org/api/reactions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getRecentReactions.html
     *
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Reactions
     */
    public function getRecentReactions(
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions
    {
        $_args = [];
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getRecentReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions::class);
    }

    /**
     * Clear recently used [message reactions](https://core.telegram.org/api/reactions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.clearRecentReactions.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function clearRecentReactions(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->messages->clearRecentReactions(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch updated information about [paid media, see here
     *     »](https://core.telegram.org/api/paid-media) for the full flow.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getExtendedMedia.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer with visible paid media messages.
     * @param list<int>|null $id IDs of currently visible messages containing paid media.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getExtendedMedia(
        int|string|array|object $peer,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getExtendedMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Changes the default value of the Time-To-Live setting, applied to all new chats.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setDefaultHistoryTTL.html
     *
     * @param int|null $period The new default Time-To-Live of all messages sent in new chats, in
     *     seconds.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setDefaultHistoryTTL(
        int|null $period = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($period !== null) {
            $_args['period'] = $period;
        }

        return (bool) $this->mp->messages->setDefaultHistoryTTL(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Gets the default value of the Time-To-Live setting, applied to all new chats.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDefaultHistoryTTL.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\DefaultHistoryTTL
     */
    public function getDefaultHistoryTTL(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\DefaultHistoryTTL
    {
        $_args = [];

        return Hydrator::object($this->mp->messages->getDefaultHistoryTTL(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\DefaultHistoryTTL::class);
    }

    /**
     * Send one or more chosen peers, as requested by a
     *     [keyboardButtonRequestPeer](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRequestPeer.html)
     *     button.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendBotRequestedPeer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The bot that sent the
     *     [keyboardButtonRequestPeer](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRequestPeer.html)
     *     button.
     * @param int|null $msg_id ID of the message that contained the reply keyboard with the
     *     [keyboardButtonRequestPeer](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRequestPeer.html)
     *     button.
     * @param string|null $webapp_req_id
     * @param int|null $button_id The `button_id` field from the
     *     [keyboardButtonRequestPeer](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonRequestPeer.html)
     *     constructor.
     * @param list<Type\InputPeer>|null $requested_peers The chosen peers.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendBotRequestedPeer(
        int|string|array|object $peer,
        int|null $msg_id = null,
        string|null $webapp_req_id = null,
        int|null $button_id = null,
        array|null $requested_peers = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($webapp_req_id !== null) {
            $_args['webapp_req_id'] = $webapp_req_id;
        }
        if ($button_id !== null) {
            $_args['button_id'] = $button_id;
        }
        if ($requested_peers !== null) {
            $_args['requested_peers'] = $requested_peers;
        }

        return Hydrator::object($this->mp->messages->sendBotRequestedPeer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Represents a list of [emoji categories](https://core.telegram.org/api/emoji-categories).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiGroups.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\EmojiGroups
     */
    public function getEmojiGroups(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getEmojiGroups(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups::class);
    }

    /**
     * Represents a list of [emoji categories](https://core.telegram.org/api/emoji-categories), to
     *     be used when selecting custom emojis to set as [custom emoji
     *     status](https://core.telegram.org/api).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiStatusGroups.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\EmojiGroups
     */
    public function getEmojiStatusGroups(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getEmojiStatusGroups(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups::class);
    }

    /**
     * Represents a list of [emoji categories](https://core.telegram.org/api/emoji-categories), to
     *     be used when selecting custom emojis to set as [profile
     *     picture](https://core.telegram.org/api/files#sticker-profile-pictures).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiProfilePhotoGroups.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\EmojiGroups
     */
    public function getEmojiProfilePhotoGroups(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getEmojiProfilePhotoGroups(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups::class);
    }

    /**
     * Look for [custom emojis](https://core.telegram.org/api/custom-emoji) associated to a UTF8
     *     emoji
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.searchCustomEmoji.html
     *
     * @param string|null $emoticon The emoji
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\EmojiList
     */
    public function searchCustomEmoji(
        string|null $emoticon = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
    {
        $_args = [];
        if ($emoticon !== null) {
            $_args['emoticon'] = $emoticon;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->searchCustomEmoji(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList::class);
    }

    /**
     * Show or hide the [real-time chat translation
     *     popup](https://core.telegram.org/api/translation) for a certain chat
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.togglePeerTranslations.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer
     * @param bool|null $disabled Whether to disable or enable the real-time chat translation popup
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function togglePeerTranslations(
        int|string|array|object $peer,
        bool|null $disabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($disabled !== null) {
            $_args['disabled'] = $disabled;
        }

        return (bool) $this->mp->messages->togglePeerTranslations(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Obtain information about a [direct link Mini
     *     App](https://core.telegram.org/api/bots/webapps#direct-link-mini-apps)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getBotApp.html
     *
     * @param Type\InputBotApp|array $app Bot app information obtained from a [Direct Mini App deep link
     *     »](https://core.telegram.org/api/links#direct-mini-app-links).
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotApp
     */
    public function getBotApp(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotApp|array $app,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotApp
    {
        $_args = ['app' => $app];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getBotApp(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotApp::class);
    }

    /**
     * Open a [bot mini app](https://core.telegram.org/bots/webapps) from a [direct Mini App deep
     *     link](https://core.telegram.org/api/links#direct-mini-app-links), sending over user
     *     information after user confirmation.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestAppWebView.html
     *
     * @param Type\InputPeer|int|string|array|object $peer If the client has clicked on the link in a
     *     Telegram chat, pass the chat's peer
     *     information; otherwise pass the bot's peer
     *     information, instead.
     * @param Type\InputBotApp|array $app The app obtained by invoking
     *     [messages.getBotApp](https://docs.madelineproto.xyz/API_docs/methods/messages.getBotApp.html)
     *     as specified in the [direct Mini App deep
     *     link](https://core.telegram.org/api/links#direct-mini-app-links)
     *     docs.
     * @param bool|null $write_allowed Set this flag if the bot is asking permission to send messages to
     *     the user as specified in the [direct Mini App deep
     *     link](https://core.telegram.org/api/links#direct-mini-app-links)
     *     docs, and the user agreed.
     * @param bool|null $compact If set, requests to open the mini app in compact mode (as opposed to
     *     normal or fullscreen mode). Must be set if the `mode` parameter of the
     *     [direct Mini App deep
     *     link](https://core.telegram.org/api/links#direct-mini-app-links) is
     *     equal to `compact`.
     * @param bool|null $fullscreen If set, requests to open the mini app in fullscreen mode (as opposed
     *     to compact or normal mode). Must be set if the `mode` parameter of
     *     the [direct Mini App deep
     *     link](https://core.telegram.org/api/links#direct-mini-app-links) is
     *     equal to `fullscreen`.
     * @param string|null $start_param If the `startapp` query string parameter is present in the
     *     [direct Mini App deep
     *     link](https://core.telegram.org/api/links#direct-mini-app-links),
     *     pass it to `start_param`.
     * @param Type\DataJSON|array|null $theme_params [Theme parameters
     *     »](https://core.telegram.org/api/bots/webapps#theme-parameters)
     * @param string|null $platform Short name of the application; 0-64 English letters, digits, and
     *     underscores
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WebViewResult
     */
    public function requestAppWebView(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotApp|array $app,
        bool|null $write_allowed = null,
        bool|null $compact = null,
        bool|null $fullscreen = null,
        string|null $start_param = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $theme_params = null,
        string|null $platform = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult
    {
        $_args = ['peer' => $peer, 'app' => $app];
        if ($write_allowed !== null) {
            $_args['write_allowed'] = $write_allowed;
        }
        if ($compact !== null) {
            $_args['compact'] = $compact;
        }
        if ($fullscreen !== null) {
            $_args['fullscreen'] = $fullscreen;
        }
        if ($start_param !== null) {
            $_args['start_param'] = $start_param;
        }
        if ($theme_params !== null) {
            $_args['theme_params'] = $theme_params;
        }
        if ($platform !== null) {
            $_args['platform'] = $platform;
        }

        return Hydrator::object($this->mp->messages->requestAppWebView(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult::class);
    }

    /**
     * Set a custom [wallpaper »](https://core.telegram.org/api/wallpapers) in a specific private
     *     chat with another user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setChatWallPaper.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The private chat where the wallpaper will be
     *     set
     * @param bool|null $for_both Only for [Premium](https://core.telegram.org/api/premium) users, sets
     *     the specified wallpaper for both users of the chat, without requiring
     *     confirmation from the other user.
     * @param bool|null $revert If we don't like the new wallpaper the other user of the chat has chosen
     *     for us using the `for_both` flag, we can re-set our previous wallpaper
     *     just on our side using this flag.
     * @param Type\InputWallPaper|array|null $wallpaper The [wallpaper
     *     »](https://core.telegram.org/api/wallpapers),
     *     obtained as described in the [wallpaper
     *     documentation
     *     »](https://core.telegram.org/api/wallpapers#uploading-wallpapers);
     *     must **not** be provided when installing a
     *     wallpaper obtained from a
     *     [messageActionSetChatWallPaper](https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetChatWallPaper.html)
     *     service message (`id` must be provided,
     *     instead).
     * @param Type\WallPaperSettings|array|null $settings Wallpaper settings, obtained as described in
     *     the [wallpaper documentation
     *     »](https://core.telegram.org/api/wallpapers#uploading-wallpapers)
     *     or from
     *     [messageActionSetChatWallPaper](https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetChatWallPaper.html).`wallpaper`.`settings`.
     * @param int|null $id If the wallpaper was obtained from a
     *     [messageActionSetChatWallPaper](https://docs.madelineproto.xyz/API_docs/constructors/messageActionSetChatWallPaper.html)
     *     service message, must contain the ID of that message.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setChatWallPaper(
        int|string|array|object $peer,
        bool|null $for_both = null,
        bool|null $revert = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper|array|null $wallpaper = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings|array|null $settings = null,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($for_both !== null) {
            $_args['for_both'] = $for_both;
        }
        if ($revert !== null) {
            $_args['revert'] = $revert;
        }
        if ($wallpaper !== null) {
            $_args['wallpaper'] = $wallpaper;
        }
        if ($settings !== null) {
            $_args['settings'] = $settings;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->setChatWallPaper(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Search for [custom emoji stickersets »](https://core.telegram.org/api/custom-emoji)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.searchEmojiStickerSets.html
     *
     * @param bool|null $exclude_featured Exclude featured stickersets from results
     * @param string|null $q Query string
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FoundStickerSets
     */
    public function searchEmojiStickerSets(
        bool|null $exclude_featured = null,
        string|null $q = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickerSets
    {
        $_args = [];
        if ($exclude_featured !== null) {
            $_args['exclude_featured'] = $exclude_featured;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->searchEmojiStickerSets(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickerSets::class);
    }

    /**
     * Returns the current [saved dialog list »](https://core.telegram.org/api/saved-messages) or
     *     [monoforum topic list »](https://core.telegram.org/api/monoforum).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSavedDialogs.html
     *
     * @param Type\InputPeer|int|string|array|object $offset_peer [Offset peer for
     *     pagination](https://core.telegram.org/api/offsets)
     * @param bool|null $exclude_pinned Exclude pinned dialogs
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, fetches the topic list of
     *     the passed monoforum, otherwise
     *     fetches the saved dialog list.
     * @param int|null $offset_date [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets) (`top_message` ID used
     *     for pagination)
     * @param int|null $limit Number of list elements to be returned
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SavedDialogs
     */
    public function getSavedDialogs(
        int|string|array|object $offset_peer,
        bool|null $exclude_pinned = null,
        int|string|array|object|null $parent_peer = null,
        int|null $offset_date = null,
        int|null $offset_id = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs
    {
        $_args = ['offset_peer' => $offset_peer];
        if ($exclude_pinned !== null) {
            $_args['exclude_pinned'] = $exclude_pinned;
        }
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getSavedDialogs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs::class);
    }

    /**
     * Fetch [saved messages »](https://core.telegram.org/api/saved-messages) forwarded from a
     *     specific peer, or fetch messages from a [monoforum topic
     *     »](https://core.telegram.org/api/monoforum).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSavedHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Target peer (or topic)
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, fetches messages from the
     *     specified monoforum, otherwise
     *     fetches from saved messages.
     * @param int|null $offset_id Only return messages starting from the specified message ID
     * @param int|null $offset_date Only return messages sent before the specified date
     * @param int|null $add_offset Number of list elements to be skipped, negative values are also
     *     accepted.
     * @param int|null $limit Number of results to return
     * @param int|null $max_id If a positive value was transferred, the method will return only messages
     *     with IDs less than **max_id**
     * @param int|null $min_id If a positive value was transferred, the method will return only messages
     *     with IDs more than **min_id**
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Result hash](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getSavedHistory(
        int|string|array|object $peer,
        int|string|array|object|null $parent_peer = null,
        int|null $offset_id = null,
        int|null $offset_date = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getSavedHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Deletes messages from a [monoforum topic »](https://core.telegram.org/api/monoforum), or
     *     deletes messages forwarded from a specific peer to [saved messages
     *     »](https://core.telegram.org/api/saved-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteSavedHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer, whose messages will be deleted from
     *     [saved messages
     *     »](https://core.telegram.org/api/saved-messages),
     *     or the ID of the topic.
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, affects the messages of
     *     the passed [monoforum topic
     *     »](https://core.telegram.org/api/monoforum),
     *     otherwise affects [saved messages
     *     »](https://core.telegram.org/api/saved-messages).
     * @param int|null $max_id Maximum ID of message to delete
     * @param int|null $min_date Delete all messages newer than this UNIX timestamp
     * @param int|null $max_date Delete all messages older than this UNIX timestamp
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function deleteSavedHistory(
        int|string|array|object $peer,
        int|string|array|object|null $parent_peer = null,
        int|null $max_id = null,
        int|null $min_date = null,
        int|null $max_date = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_date !== null) {
            $_args['min_date'] = $min_date;
        }
        if ($max_date !== null) {
            $_args['max_date'] = $max_date;
        }

        return Hydrator::object($this->mp->messages->deleteSavedHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * Get pinned [saved dialogs, see here »](https://core.telegram.org/api/saved-messages) for
     *     more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPinnedSavedDialogs.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SavedDialogs
     */
    public function getPinnedSavedDialogs(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs
    {
        $_args = [];

        return Hydrator::object($this->mp->messages->getPinnedSavedDialogs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs::class);
    }

    /**
     * Pin or unpin a [saved message dialog »](https://core.telegram.org/api/saved-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleSavedDialogPin.html
     *
     * @param Type\InputDialogPeer|array $peer The dialog to pin
     * @param bool|null $pinned Whether to pin or unpin the dialog
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleSavedDialogPin(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputDialogPeer|array $peer,
        bool|null $pinned = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($pinned !== null) {
            $_args['pinned'] = $pinned;
        }

        return (bool) $this->mp->messages->toggleSavedDialogPin(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reorder pinned [saved message dialogs »](https://core.telegram.org/api/saved-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reorderPinnedSavedDialogs.html
     *
     * @param bool|null $force If set, dialogs pinned server-side but not present in the `order` field
     *     will be unpinned.
     * @param list<Type\InputDialogPeer>|null $order New dialog order
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderPinnedSavedDialogs(
        bool|null $force = null,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->messages->reorderPinnedSavedDialogs(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch the full list of [saved message
     *     tags](https://core.telegram.org/api/saved-messages#tags) created by the user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSavedReactionTags.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer If set, returns tags only used in the
     *     specified [saved message
     *     dialog](https://core.telegram.org/api/saved-messages#saved-message-dialogs).
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SavedReactionTags
     */
    public function getSavedReactionTags(
        int|string|array|object|null $peer = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedReactionTags
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getSavedReactionTags(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedReactionTags::class);
    }

    /**
     * Update the [description of a saved message tag
     *     »](https://core.telegram.org/api/saved-messages#tags).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.updateSavedReactionTag.html
     *
     * @param Type\Reaction|array $reaction [Reaction](https://core.telegram.org/api/reactions)
     *     associated to the tag
     * @param string|null $title Tag description, max 12 UTF-8 characters; to remove the description
     *     call the method without setting this flag.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateSavedReactionTag(
        \Bazzastyle\BazzaUserBot\Tl\Type\Reaction|array $reaction,
        string|null $title = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['reaction' => $reaction];
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return (bool) $this->mp->messages->updateSavedReactionTag(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch a default recommended list of [saved message tag
     *     reactions](https://core.telegram.org/api/saved-messages#tags).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getDefaultTagReactions.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Reactions
     */
    public function getDefaultTagReactions(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getDefaultTagReactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Reactions::class);
    }

    /**
     * Get the exact read date of one of our messages, sent to a private chat with another user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getOutboxReadDate.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The user to whom we sent the message.
     * @param int|null $msg_id The message ID.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\OutboxReadDate
     */
    public function getOutboxReadDate(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\OutboxReadDate
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->getOutboxReadDate(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\OutboxReadDate::class);
    }

    /**
     * Fetch basic info about all existing [quick reply
     *     shortcuts](https://core.telegram.org/api/business#quick-reply-shortcuts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getQuickReplies.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Hash for pagination, generated as specified [here
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts) (not the
     *     usual algorithm used for hash generation.)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\QuickReplies
     */
    public function getQuickReplies(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\QuickReplies
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getQuickReplies(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\QuickReplies::class);
    }

    /**
     * Reorder [quick reply
     *     shortcuts](https://core.telegram.org/api/business#quick-reply-shortcuts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reorderQuickReplies.html
     *
     * @param list<int>|null $order IDs of all created [quick reply
     *     shortcuts](https://core.telegram.org/api/business#quick-reply-shortcuts),
     *     in the desired order.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderQuickReplies(
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->messages->reorderQuickReplies(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Before offering the user the choice to add a message to a [quick reply
     *     shortcut](https://core.telegram.org/api/business#quick-reply-shortcuts), to make sure that
     *     none of the limits specified [here
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts) were reached.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.checkQuickReplyShortcut.html
     *
     * @param string|null $shortcut Shorcut name (not ID!).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkQuickReplyShortcut(
        string|null $shortcut = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($shortcut !== null) {
            $_args['shortcut'] = $shortcut;
        }

        return (bool) $this->mp->messages->checkQuickReplyShortcut(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Rename a [quick reply
     *     shortcut](https://core.telegram.org/api/business#quick-reply-shortcuts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editQuickReplyShortcut.html
     *
     * @param int|null $shortcut_id [Shortcut
     *     ID](https://core.telegram.org/api/business#quick-reply-shortcuts).
     * @param string|null $shortcut New shortcut name.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editQuickReplyShortcut(
        int|null $shortcut_id = null,
        string|null $shortcut = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($shortcut_id !== null) {
            $_args['shortcut_id'] = $shortcut_id;
        }
        if ($shortcut !== null) {
            $_args['shortcut'] = $shortcut;
        }

        return (bool) $this->mp->messages->editQuickReplyShortcut(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Completely delete a [quick reply
     *     shortcut](https://core.telegram.org/api/business#quick-reply-shortcuts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteQuickReplyShortcut.html
     *
     * @param int|null $shortcut_id [Shortcut
     *     ID](https://core.telegram.org/api/business#quick-reply-shortcuts)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteQuickReplyShortcut(
        int|null $shortcut_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($shortcut_id !== null) {
            $_args['shortcut_id'] = $shortcut_id;
        }

        return (bool) $this->mp->messages->deleteQuickReplyShortcut(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch (a subset or all) messages in a [quick reply shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getQuickReplyMessages.html
     *
     * @param int|null $shortcut_id Quick reply shortcut ID.
     * @param list<int>|null $id IDs of the messages to fetch, if empty fetches all of them.
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Hash for pagination, generated as specified [here
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts) (not the
     *     usual algorithm used for hash generation).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getQuickReplyMessages(
        int|null $shortcut_id = null,
        array|null $id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = [];
        if ($shortcut_id !== null) {
            $_args['shortcut_id'] = $shortcut_id;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getQuickReplyMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * Send a [quick reply shortcut
     *     »](https://core.telegram.org/api/business#quick-reply-shortcuts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendQuickReplyMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where to send the shortcut (users
     *     only, for now).
     * @param int|null $shortcut_id The ID of the quick reply shortcut to send.
     * @param list<int>|null $id Specify a subset of messages from the shortcut to send; if empty,
     *     defaults to all of them.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendQuickReplyMessages(
        int|string|array|object $peer,
        int|null $shortcut_id = null,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($shortcut_id !== null) {
            $_args['shortcut_id'] = $shortcut_id;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->sendQuickReplyMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Delete one or more messages from a [quick reply
     *     shortcut](https://core.telegram.org/api/business#quick-reply-shortcuts). This will also emit
     *     an
     *     [updateDeleteQuickReplyMessages](https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteQuickReplyMessages.html)
     *     update.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteQuickReplyMessages.html
     *
     * @param int|null $shortcut_id [Shortcut
     *     ID](https://core.telegram.org/api/business#quick-reply-shortcuts).
     * @param list<int>|null $id IDs of shortcut messages to delete.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteQuickReplyMessages(
        int|null $shortcut_id = null,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($shortcut_id !== null) {
            $_args['shortcut_id'] = $shortcut_id;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->deleteQuickReplyMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Enable or disable [folder tags »](https://core.telegram.org/api/folders#folder-tags).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleDialogFilterTags.html
     *
     * @param bool|null $enabled Enable or disable folder tags.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleDialogFilterTags(
        bool|null $enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return (bool) $this->mp->messages->toggleDialogFilterTags(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch all [stickersets »](https://core.telegram.org/api/stickers) owned by the current user.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getMyStickers.html
     *
     * @param int|null $offset_id [Offsets for pagination, for more info click
     *     here](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\MyStickers
     */
    public function getMyStickers(
        int|null $offset_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MyStickers
    {
        $_args = [];
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getMyStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MyStickers::class);
    }

    /**
     * Represents a list of [emoji categories](https://core.telegram.org/api/emoji-categories), to
     *     be used when choosing a sticker.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiStickerGroups.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\EmojiGroups
     */
    public function getEmojiStickerGroups(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getEmojiStickerGroups(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGroups::class);
    }

    /**
     * Fetch the full list of usable [animated message effects
     *     »](https://core.telegram.org/api/effects).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getAvailableEffects.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AvailableEffects
     */
    public function getAvailableEffects(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableEffects
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getAvailableEffects(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AvailableEffects::class);
    }

    /**
     * Edit/create a [fact-check](https://core.telegram.org/api/factcheck) on a message.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editFactCheck.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the message was sent
     * @param Type\TextWithEntities|array $text Fact-check (maximum UTF-8 length specified in
     *     [appConfig.factcheck_length_limit](https://core.telegram.org/api/config#factcheck-length-limit)).
     * @param int|null $msg_id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editFactCheck(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array $text,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'text' => $text];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->editFactCheck(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Delete a [fact-check](https://core.telegram.org/api/factcheck) from a message.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteFactCheck.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the message was sent.
     * @param int|null $msg_id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteFactCheck(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->deleteFactCheck(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Fetch one or more [factchecks, see here »](https://core.telegram.org/api/factcheck) for the
     *     full flow.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getFactCheck.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the messages were sent.
     * @param list<int>|null $msg_id Messages that have associated
     *     [factCheck](https://docs.madelineproto.xyz/API_docs/constructors/factCheck.html)
     *     constructors with the `need_check` flag set.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\FactCheck>
     */
    public function getFactCheck(
        int|string|array|object $peer,
        array|null $msg_id = null,
        array $_extra = [],
    ): array
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::list($this->mp->messages->getFactCheck(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FactCheck::class);
    }

    /**
     * Open a [Main Mini App](https://core.telegram.org/api/bots/webapps#main-mini-apps).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestMainWebView.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Currently open chat, may be
     *     [inputPeerEmpty](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerEmpty.html)
     *     if no chat is currently open.
     * @param Type\InputUser|int|string|array|object $bot Bot that owns the main mini app.
     * @param bool|null $compact If set, requests to open the mini app in compact mode (as opposed to
     *     normal or fullscreen mode). Must be set if the `mode` parameter of the
     *     [Main Mini App
     *     link](https://core.telegram.org/api/links#main-mini-app-links) is equal
     *     to `compact`.
     * @param bool|null $fullscreen If set, requests to open the mini app in fullscreen mode (as opposed
     *     to compact or normal mode). Must be set if the `mode` parameter of
     *     the [Main Mini App
     *     link](https://core.telegram.org/api/links#main-mini-app-links) is
     *     equal to `fullscreen`.
     * @param string|null $start_param Start parameter, if opening from a [Main Mini App link
     *     »](https://core.telegram.org/api/links#main-mini-app-links).
     * @param Type\DataJSON|array|null $theme_params [Theme parameters
     *     »](https://core.telegram.org/api/bots/webapps#theme-parameters)
     * @param string|null $platform Short name of the application; 0-64 English letters, digits, and
     *     underscores
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WebViewResult
     */
    public function requestMainWebView(
        int|string|array|object $peer,
        int|string|array|object $bot,
        bool|null $compact = null,
        bool|null $fullscreen = null,
        string|null $start_param = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $theme_params = null,
        string|null $platform = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult
    {
        $_args = ['peer' => $peer, 'bot' => $bot];
        if ($compact !== null) {
            $_args['compact'] = $compact;
        }
        if ($fullscreen !== null) {
            $_args['fullscreen'] = $fullscreen;
        }
        if ($start_param !== null) {
            $_args['start_param'] = $start_param;
        }
        if ($theme_params !== null) {
            $_args['theme_params'] = $theme_params;
        }
        if ($platform !== null) {
            $_args['platform'] = $platform;
        }

        return Hydrator::object($this->mp->messages->requestMainWebView(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult::class);
    }

    /**
     * Sends one or more [paid Telegram Star reactions
     *     »](https://core.telegram.org/api/reactions#paid-reactions), transferring [Telegram Stars
     *     »](https://core.telegram.org/api/stars) to a channel's balance.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.sendPaidReaction.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The channel
     * @param int|null $msg_id The message to react to
     * @param int|null $count The number of [stars](https://core.telegram.org/api/stars) to send (each
     *     will increment the reaction counter by one).
     * @param Type\PaidReactionPrivacy|array|null $private Each post with star reactions has a
     *     leaderboard with the top senders, but users
     *     can opt out of appearing there if they prefer
     *     more privacy. Not populating this field will
     *     use the default reaction privacy, stored on
     *     the server and synced to clients using
     *     [updatePaidReactionPrivacy](https://docs.madelineproto.xyz/API_docs/constructors/updatePaidReactionPrivacy.html)
     *     (see
     *     [here](https://core.telegram.org/api/reactions#paid-reaction-privacy)
     *     for more info).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendPaidReaction(
        int|string|array|object $peer,
        int|null $msg_id = null,
        int|null $count = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy|array|null $private = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($count !== null) {
            $_args['count'] = $count;
        }
        if ($private !== null) {
            $_args['private'] = $private;
        }

        return Hydrator::object($this->mp->messages->sendPaidReaction(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Changes the privacy of already sent [paid
     *     reactions](https://core.telegram.org/api/reactions#paid-reactions) on a specific message.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.togglePaidReactionPrivacy.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The channel
     * @param Type\PaidReactionPrivacy|array $private If true, makes the current anonymous in the top
     *     sender leaderboard for this message; otherwise,
     *     does the opposite.
     * @param int|null $msg_id The ID of the message to which we sent the paid reactions
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function togglePaidReactionPrivacy(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy|array $private,
        int|null $msg_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'private' => $private];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return (bool) $this->mp->messages->togglePaidReactionPrivacy(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetches an
     *     [updatePaidReactionPrivacy](https://docs.madelineproto.xyz/API_docs/constructors/updatePaidReactionPrivacy.html)
     *     update with the current [default paid reaction privacy, see here
     *     »](https://core.telegram.org/api/reactions#paid-reactions) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPaidReactionPrivacy.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getPaidReactionPrivacy(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];

        return Hydrator::object($this->mp->messages->getPaidReactionPrivacy(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Mark a specific [sponsored message »](https://core.telegram.org/api/sponsored-messages) as
     *     read
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.viewSponsoredMessage.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function viewSponsoredMessage(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->messages->viewSponsoredMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Informs the server that the user has interacted with a sponsored message in [one of the ways
     *     listed here
     *     »](https://core.telegram.org/api/sponsored-messages#clicking-on-sponsored-messages).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.clickSponsoredMessage.html
     *
     * @param bool|null $media The user clicked on the media
     * @param bool|null $fullscreen The user expanded the video to full screen, and then clicked on it.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function clickSponsoredMessage(
        bool|null $media = null,
        bool|null $fullscreen = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($fullscreen !== null) {
            $_args['fullscreen'] = $fullscreen;
        }

        return (bool) $this->mp->messages->clickSponsoredMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Report a [sponsored message »](https://core.telegram.org/api/sponsored-messages), see [here
     *     »](https://core.telegram.org/api/sponsored-messages#reporting-sponsored-messages) for more
     *     info on the full flow.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportSponsoredMessage.html
     *
     * @param string|null $option Chosen report option, initially an empty string, see [here
     *     »](https://core.telegram.org/api/sponsored-messages#reporting-sponsored-messages)
     *     for more info on the full flow.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Channels\SponsoredMessageReportResult
     */
    public function reportSponsoredMessage(
        string|null $option = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SponsoredMessageReportResult
    {
        $_args = [];
        if ($option !== null) {
            $_args['option'] = $option;
        }

        return Hydrator::object($this->mp->messages->reportSponsoredMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SponsoredMessageReportResult::class);
    }

    /**
     * Get a list of [sponsored messages for a peer, see here
     *     »](https://core.telegram.org/api/sponsored-messages) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSponsoredMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The currently open channel/bot.
     * @param int|null $msg_id Must be set when fetching [sponsored messages to show on channel videos
     *     »](https://core.telegram.org/api/sponsored-messages#getting-sponsored-video-advertisements).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SponsoredMessages
     */
    public function getSponsoredMessages(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SponsoredMessages
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->getSponsoredMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SponsoredMessages::class);
    }

    /**
     * Save a [prepared inline
     *     message](https://core.telegram.org/api/bots/inline#21-using-a-prepared-inline-message), to be
     *     shared by the user of the mini app using a [web_app_send_prepared_message
     *     event](https://core.telegram.org/api/web-events#web-app-send-prepared-message)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.savePreparedInlineMessage.html
     *
     * @param Type\InputBotInlineResult|array $result The message
     * @param Type\InputUser|int|string|array|object $user_id The user to whom the
     *     [web_app_send_prepared_message
     *     event](https://core.telegram.org/api/web-events#web-app-send-prepared-message)
     *     event will be sent
     * @param list<Type\InlineQueryPeerType>|null $peer_types Types of chats where this message can be
     *     sent
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotPreparedInlineMessage
     */
    public function savePreparedInlineMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult|array $result,
        int|string|array|object $user_id,
        array|null $peer_types = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotPreparedInlineMessage
    {
        $_args = ['result' => $result, 'user_id' => $user_id];
        if ($peer_types !== null) {
            $_args['peer_types'] = $peer_types;
        }

        return Hydrator::object($this->mp->messages->savePreparedInlineMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotPreparedInlineMessage::class);
    }

    /**
     * Obtain a [prepared inline
     *     message](https://core.telegram.org/api/bots/inline#21-using-a-prepared-inline-message)
     *     generated by a [mini app](https://core.telegram.org/api/bots/webapps): invoked when handling
     *     [web_app_send_prepared_message
     *     events](https://core.telegram.org/api/web-events#web-app-send-prepared-message)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPreparedInlineMessage.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the mini app that emitted
     *     the [web_app_send_prepared_message
     *     event](https://core.telegram.org/api/web-events#web-app-send-prepared-message)
     * @param string|null $id The `id` from the [web_app_send_prepared_message
     *     event](https://core.telegram.org/api/web-events#web-app-send-prepared-message)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\PreparedInlineMessage
     */
    public function getPreparedInlineMessage(
        int|string|array|object $bot,
        string|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PreparedInlineMessage
    {
        $_args = ['bot' => $bot];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getPreparedInlineMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PreparedInlineMessage::class);
    }

    /**
     * Search for stickers using AI-powered keyword search
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.searchStickers.html
     *
     * @param bool|null $emojis If set, returns [custom emoji
     *     stickers](https://core.telegram.org/api/custom-emoji)
     * @param string|null $q The search term
     * @param string|null $emoticon Space-separated list of emojis to search for
     * @param list<string>|null $lang_code List of possible IETF language tags of the user's input
     *     language; may be empty if unknown
     * @param int|null $offset [Offset for pagination](https://core.telegram.org/api/offsets)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     [Hash used for caching, for more info click
     *     here](https://core.telegram.org/api/offsets#hash-generation). The hash may
     *     be generated locally by using the `id`s of the returned or stored sticker
     *     [document](https://docs.madelineproto.xyz/API_docs/constructors/document.html)s.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\FoundStickers
     */
    public function searchStickers(
        bool|null $emojis = null,
        string|null $q = null,
        string|null $emoticon = null,
        array|null $lang_code = null,
        int|null $offset = null,
        int|null $limit = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickers
    {
        $_args = [];
        if ($emojis !== null) {
            $_args['emojis'] = $emojis;
        }
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($emoticon !== null) {
            $_args['emoticon'] = $emoticon;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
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

        return Hydrator::object($this->mp->messages->searchStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FoundStickers::class);
    }

    /**
     * Used for [Telegram Gateway verification messages
     *     »](https://telegram.org/blog/star-messages-gateway-2-0-and-more#save-even-more-on-user-verification):
     *     indicate to the server that one or more
     *     [message](https://docs.madelineproto.xyz/API_docs/constructors/message.html)s were received
     *     by the client, if requested by the
     *     [message](https://docs.madelineproto.xyz/API_docs/constructors/message.html).**report_delivery_until_date**
     *     flag or the equivalent flag in [push
     *     notifications](https://core.telegram.org/api/push-updates).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportMessagesDelivery.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where the messages were received.
     * @param bool|null $push Must be set if the messages were received from a [push
     *     notification](https://core.telegram.org/api/push-updates).
     * @param list<int>|null $id The IDs of the received messages.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportMessagesDelivery(
        int|string|array|object $peer,
        bool|null $push = null,
        array|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($push !== null) {
            $_args['push'] = $push;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->messages->reportMessagesDelivery(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Obtain information about specific [saved message dialogs
     *     »](https://core.telegram.org/api/saved-messages#saved-message-dialogs) or [monoforum topics
     *     »](https://core.telegram.org/api/monoforum).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getSavedDialogsByID.html
     *
     * @param Type\InputPeer|int|string|array|object|null $parent_peer If set, fetches [monoforum topics
     *     »](https://core.telegram.org/api/monoforum),
     *     otherwise fetches [saved message
     *     dialogs
     *     »](https://core.telegram.org/api/saved-messages#saved-message-dialogs).
     * @param list<Type\InputPeer>|null $ids IDs of dialogs (topics) to fetch.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\SavedDialogs
     */
    public function getSavedDialogsByID(
        int|string|array|object|null $parent_peer = null,
        array|null $ids = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs
    {
        $_args = [];
        if ($parent_peer !== null) {
            $_args['parent_peer'] = $parent_peer;
        }
        if ($ids !== null) {
            $_args['ids'] = $ids;
        }

        return Hydrator::object($this->mp->messages->getSavedDialogsByID(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs::class);
    }

    /**
     * Mark messages as read in a [monoforum topic »](https://core.telegram.org/api/monoforum).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readSavedHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $parent_peer ID of the monoforum group.
     * @param Type\InputPeer|int|string|array|object $peer ID of the topic.
     * @param int|null $max_id If a positive value is passed, only messages with identifiers less or
     *     equal than the given one will be read.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function readSavedHistory(
        int|string|array|object $parent_peer,
        int|string|array|object $peer,
        int|null $max_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['parent_peer' => $parent_peer, 'peer' => $peer];
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }

        return (bool) $this->mp->messages->readSavedHistory(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Mark one or more items of a [todo list »](https://core.telegram.org/api/todo) as completed
     *     or not completed.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleTodoCompleted.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the todo list was posted.
     * @param int|null $msg_id ID of the message with the todo list.
     * @param list<int>|null $completed Items to mark as completed.
     * @param list<int>|null $incompleted Items to mark as not completed.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleTodoCompleted(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array|null $completed = null,
        array|null $incompleted = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($completed !== null) {
            $_args['completed'] = $completed;
        }
        if ($incompleted !== null) {
            $_args['incompleted'] = $incompleted;
        }

        return Hydrator::object($this->mp->messages->toggleTodoCompleted(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Appends one or more items to a [todo list »](https://core.telegram.org/api/todo).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.appendTodoList.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the todo list was posted.
     * @param int|null $msg_id ID of the message with the todo list.
     * @param list<Type\TodoItem>|null $list Items to append.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function appendTodoList(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array|null $list = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($list !== null) {
            $_args['list'] = $list;
        }

        return Hydrator::object($this->mp->messages->appendTodoList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Approve or reject a [suggested post »](https://core.telegram.org/api/suggested-posts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.toggleSuggestedPostApproval.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Both for users and channels, must contain the
     *     ID of the [direct messages monoforum
     *     »](https://core.telegram.org/api/monoforum)
     *     (for channels, the topic ID is extracted
     *     automatically from the `msg_id`).
     * @param bool|null $reject Reject the suggested post.
     * @param int|null $msg_id ID of the suggestion message.
     * @param int|null $schedule_date Custom scheduling date.
     * @param string|null $reject_comment Optional comment for rejections (can only be used if `reject`
     *     is set).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleSuggestedPostApproval(
        int|string|array|object $peer,
        bool|null $reject = null,
        int|null $msg_id = null,
        int|null $schedule_date = null,
        string|null $reject_comment = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($reject !== null) {
            $_args['reject'] = $reject;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }
        if ($reject_comment !== null) {
            $_args['reject_comment'] = $reject_comment;
        }

        return Hydrator::object($this->mp->messages->toggleSuggestedPostApproval(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.getForumTopics parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getForumTopics.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param string|null $q
     * @param int|null $icon_emoji_id
     * @param bool|null $closed
     * @param int|null $offset_date
     * @param int|null $offset_id
     * @param int|null $offset_topic
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ForumTopics
     */
    public function getForumTopics(
        int|string|array|object $peer,
        string|null $q = null,
        int|null $icon_emoji_id = null,
        bool|null $closed = null,
        int|null $offset_date = null,
        int|null $offset_id = null,
        int|null $offset_topic = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ForumTopics
    {
        $_args = ['peer' => $peer];
        if ($q !== null) {
            $_args['q'] = $q;
        }
        if ($icon_emoji_id !== null) {
            $_args['icon_emoji_id'] = $icon_emoji_id;
        }
        if ($closed !== null) {
            $_args['closed'] = $closed;
        }
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($offset_topic !== null) {
            $_args['offset_topic'] = $offset_topic;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->messages->getForumTopics(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ForumTopics::class);
    }

    /**
     * messages.getForumTopicsByID parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getForumTopicsByID.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param list<int>|null $topics
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ForumTopics
     */
    public function getForumTopicsByID(
        int|string|array|object $peer,
        array|null $topics = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ForumTopics
    {
        $_args = ['peer' => $peer];
        if ($topics !== null) {
            $_args['topics'] = $topics;
        }

        return Hydrator::object($this->mp->messages->getForumTopicsByID(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ForumTopics::class);
    }

    /**
     * messages.editForumTopic parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editForumTopic.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $topic_id
     * @param string|null $title
     * @param int|null $icon_emoji_id
     * @param bool|null $closed
     * @param bool|null $hidden
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editForumTopic(
        int|string|array|object $peer,
        int|null $topic_id = null,
        string|null $title = null,
        int|null $icon_emoji_id = null,
        bool|null $closed = null,
        bool|null $hidden = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($topic_id !== null) {
            $_args['topic_id'] = $topic_id;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($icon_emoji_id !== null) {
            $_args['icon_emoji_id'] = $icon_emoji_id;
        }
        if ($closed !== null) {
            $_args['closed'] = $closed;
        }
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }

        return Hydrator::object($this->mp->messages->editForumTopic(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.updatePinnedForumTopic parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.updatePinnedForumTopic.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $topic_id
     * @param bool|null $pinned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updatePinnedForumTopic(
        int|string|array|object $peer,
        int|null $topic_id = null,
        bool|null $pinned = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($topic_id !== null) {
            $_args['topic_id'] = $topic_id;
        }
        if ($pinned !== null) {
            $_args['pinned'] = $pinned;
        }

        return Hydrator::object($this->mp->messages->updatePinnedForumTopic(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.reorderPinnedForumTopics parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reorderPinnedForumTopics.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $force
     * @param list<int>|null $order
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function reorderPinnedForumTopics(
        int|string|array|object $peer,
        bool|null $force = null,
        array|null $order = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return Hydrator::object($this->mp->messages->reorderPinnedForumTopics(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.createForumTopic parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.createForumTopic.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $title_missing
     * @param string|null $title
     * @param int|null $icon_color
     * @param int|null $icon_emoji_id
     * @param Type\InputPeer|int|string|array|object|null $send_as
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function createForumTopic(
        int|string|array|object $peer,
        bool|null $title_missing = null,
        string|null $title = null,
        int|null $icon_color = null,
        int|null $icon_emoji_id = null,
        int|string|array|object|null $send_as = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($title_missing !== null) {
            $_args['title_missing'] = $title_missing;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($icon_color !== null) {
            $_args['icon_color'] = $icon_color;
        }
        if ($icon_emoji_id !== null) {
            $_args['icon_emoji_id'] = $icon_emoji_id;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }

        return Hydrator::object($this->mp->messages->createForumTopic(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.deleteTopicHistory parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteTopicHistory.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $top_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function deleteTopicHistory(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }

        return Hydrator::object($this->mp->messages->deleteTopicHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * messages.getEmojiGameInfo parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getEmojiGameInfo.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\EmojiGameInfo
     */
    public function getEmojiGameInfo(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameInfo
    {
        $_args = [];

        return Hydrator::object($this->mp->messages->getEmojiGameInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameInfo::class);
    }

    /**
     * messages.summarizeText parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.summarizeText.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $id
     * @param string|null $to_lang
     * @param string|null $tone
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\TextWithEntities
     */
    public function summarizeText(
        int|string|array|object $peer,
        int|null $id = null,
        string|null $to_lang = null,
        string|null $tone = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($to_lang !== null) {
            $_args['to_lang'] = $to_lang;
        }
        if ($tone !== null) {
            $_args['tone'] = $tone;
        }

        return Hydrator::object($this->mp->messages->summarizeText(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class);
    }

    /**
     * messages.editChatCreator parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatCreator.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\InputUser|int|string|array|object $user_id
     * @param Type\InputCheckPasswordSRP|array $password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editChatCreator(
        int|string|array|object $peer,
        int|string|array|object $user_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array $password,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'user_id' => $user_id, 'password' => $password];

        return Hydrator::object($this->mp->messages->editChatCreator(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.getFutureChatCreatorAfterLeave parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getFutureChatCreatorAfterLeave.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function getFutureChatCreatorAfterLeave(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->messages->getFutureChatCreatorAfterLeave(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * messages.editChatParticipantRank parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editChatParticipantRank.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\InputPeer|int|string|array|object $participant
     * @param string|null $rank
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editChatParticipantRank(
        int|string|array|object $peer,
        int|string|array|object $participant,
        string|null $rank = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'participant' => $participant];
        if ($rank !== null) {
            $_args['rank'] = $rank;
        }

        return Hydrator::object($this->mp->messages->editChatParticipantRank(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.declineUrlAuth parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.declineUrlAuth.html
     *
     * @param string|null $url
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function declineUrlAuth(
        string|null $url = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($url !== null) {
            $_args['url'] = $url;
        }

        return (bool) $this->mp->messages->declineUrlAuth(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.checkUrlAuthMatchCode parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.checkUrlAuthMatchCode.html
     *
     * @param string|null $url
     * @param string|null $match_code
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkUrlAuthMatchCode(
        string|null $url = null,
        string|null $match_code = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($url !== null) {
            $_args['url'] = $url;
        }
        if ($match_code !== null) {
            $_args['match_code'] = $match_code;
        }

        return (bool) $this->mp->messages->checkUrlAuthMatchCode(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.composeMessageWithAI parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.composeMessageWithAI.html
     *
     * @param Type\TextWithEntities|array $text
     * @param bool|null $proofread
     * @param bool|null $emojify
     * @param string|null $translate_to_lang
     * @param Type\InputAiComposeTone|array|null $tone
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ComposedMessageWithAI
     */
    public function composeMessageWithAI(
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array $text,
        bool|null $proofread = null,
        bool|null $emojify = null,
        string|null $translate_to_lang = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array|null $tone = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ComposedMessageWithAI
    {
        $_args = ['text' => $text];
        if ($proofread !== null) {
            $_args['proofread'] = $proofread;
        }
        if ($emojify !== null) {
            $_args['emojify'] = $emojify;
        }
        if ($translate_to_lang !== null) {
            $_args['translate_to_lang'] = $translate_to_lang;
        }
        if ($tone !== null) {
            $_args['tone'] = $tone;
        }

        return Hydrator::object($this->mp->messages->composeMessageWithAI(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ComposedMessageWithAI::class);
    }

    /**
     * messages.reportReadMetrics parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportReadMetrics.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param list<Type\InputMessageReadMetric>|null $metrics
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportReadMetrics(
        int|string|array|object $peer,
        array|null $metrics = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($metrics !== null) {
            $_args['metrics'] = $metrics;
        }

        return (bool) $this->mp->messages->reportReadMetrics(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.reportMusicListen parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportMusicListen.html
     *
     * @param Type\InputDocument|array|object $id
     * @param int|null $listened_duration
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportMusicListen(
        array|object $id,
        int|null $listened_duration = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($listened_duration !== null) {
            $_args['listened_duration'] = $listened_duration;
        }

        return (bool) $this->mp->messages->reportMusicListen(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.addPollAnswer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.addPollAnswer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\PollAnswer|array $answer
     * @param int|null $msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function addPollAnswer(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\PollAnswer|array $answer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'answer' => $answer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->addPollAnswer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.deletePollAnswer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deletePollAnswer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $msg_id
     * @param string|null $option
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deletePollAnswer(
        int|string|array|object $peer,
        int|null $msg_id = null,
        string|null $option = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($option !== null) {
            $_args['option'] = $option;
        }

        return Hydrator::object($this->mp->messages->deletePollAnswer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.getUnreadPollVotes parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getUnreadPollVotes.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $top_msg_id
     * @param int|null $offset_id
     * @param int|null $add_offset
     * @param int|null $limit
     * @param int|null $max_id
     * @param int|null $min_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getUnreadPollVotes(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        int|null $offset_id = null,
        int|null $add_offset = null,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }
        if ($offset_id !== null) {
            $_args['offset_id'] = $offset_id;
        }
        if ($add_offset !== null) {
            $_args['add_offset'] = $add_offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }

        return Hydrator::object($this->mp->messages->getUnreadPollVotes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * messages.readPollVotes parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.readPollVotes.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $top_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\AffectedHistory
     */
    public function readPollVotes(
        int|string|array|object $peer,
        int|null $top_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
    {
        $_args = ['peer' => $peer];
        if ($top_msg_id !== null) {
            $_args['top_msg_id'] = $top_msg_id;
        }

        return Hydrator::object($this->mp->messages->readPollVotes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory::class);
    }

    /**
     * messages.setBotGuestChatResult parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setBotGuestChatResult.html
     *
     * @param Type\InputBotInlineResult|array $result
     * @param int|null $query_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\InputBotInlineMessageID
     */
    public function setBotGuestChatResult(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineResult|array $result,
        int|null $query_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID
    {
        $_args = ['result' => $result];
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }

        return Hydrator::object($this->mp->messages->setBotGuestChatResult(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID::class);
    }

    /**
     * messages.deleteParticipantReactions parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteParticipantReactions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\InputPeer|int|string|array|object $participant
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteParticipantReactions(
        int|string|array|object $peer,
        int|string|array|object $participant,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'participant' => $participant];

        return (bool) $this->mp->messages->deleteParticipantReactions(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.deleteParticipantReaction parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.deleteParticipantReaction.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\InputPeer|int|string|array|object $participant
     * @param int|null $msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteParticipantReaction(
        int|string|array|object $peer,
        int|string|array|object $participant,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'participant' => $participant];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->messages->deleteParticipantReaction(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.getPersonalChannelHistory parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getPersonalChannelHistory.html
     *
     * @param Type\InputUser|int|string|array|object $user_id
     * @param int|null $limit
     * @param int|null $max_id
     * @param int|null $min_id
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getPersonalChannelHistory(
        int|string|array|object $user_id,
        int|null $limit = null,
        int|null $max_id = null,
        int|null $min_id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['user_id' => $user_id];
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($min_id !== null) {
            $_args['min_id'] = $min_id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getPersonalChannelHistory(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * messages.getRichMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getRichMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Messages
     */
    public function getRichMessage(
        int|string|array|object $peer,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->messages->getRichMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages::class);
    }

    /**
     * messages.translateRichMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.translateRichMessage.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param list<int>|null $id
     * @param list<Type\InputRichMessage>|null $text
     * @param string|null $to_lang
     * @param string|null $tone
     * @param string|null $ref
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\TranslatedRichMessage
     */
    public function translateRichMessage(
        int|string|array|object|null $peer = null,
        array|null $id = null,
        array|null $text = null,
        string|null $to_lang = null,
        string|null $tone = null,
        string|null $ref = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedRichMessage
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($text !== null) {
            $_args['text'] = $text;
        }
        if ($to_lang !== null) {
            $_args['to_lang'] = $to_lang;
        }
        if ($tone !== null) {
            $_args['tone'] = $tone;
        }
        if ($ref !== null) {
            $_args['ref'] = $ref;
        }

        return Hydrator::object($this->mp->messages->translateRichMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranslatedRichMessage::class);
    }

    /**
     * messages.composeRichMessageWithAI parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.composeRichMessageWithAI.html
     *
     * @param bool|null $proofread
     * @param bool|null $emojify
     * @param Type\InputRichMessage|array|null $text
     * @param string|null $translate_to_lang
     * @param Type\InputAiComposeTone|array|null $tone
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\ComposedRichMessageWithAI
     */
    public function composeRichMessageWithAI(
        bool|null $proofread = null,
        bool|null $emojify = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $text = null,
        string|null $translate_to_lang = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array|null $tone = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ComposedRichMessageWithAI
    {
        $_args = [];
        if ($proofread !== null) {
            $_args['proofread'] = $proofread;
        }
        if ($emojify !== null) {
            $_args['emojify'] = $emojify;
        }
        if ($text !== null) {
            $_args['text'] = $text;
        }
        if ($translate_to_lang !== null) {
            $_args['translate_to_lang'] = $translate_to_lang;
        }
        if ($tone !== null) {
            $_args['tone'] = $tone;
        }

        return Hydrator::object($this->mp->messages->composeRichMessageWithAI(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ComposedRichMessageWithAI::class);
    }

    /**
     * messages.requestChatJoinWebView parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.requestChatJoinWebView.html
     *
     * @param int|null $query_id
     * @param Type\DataJSON|array|null $theme_params
     * @param string|null $platform
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WebViewResult
     */
    public function requestChatJoinWebView(
        int|null $query_id = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $theme_params = null,
        string|null $platform = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult
    {
        $_args = [];
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($theme_params !== null) {
            $_args['theme_params'] = $theme_params;
        }
        if ($platform !== null) {
            $_args['platform'] = $platform;
        }

        return Hydrator::object($this->mp->messages->requestChatJoinWebView(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WebViewResult::class);
    }

    /**
     * messages.setShareTheme parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setShareTheme.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\ShareTheme|array $theme
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setShareTheme(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme|array $theme,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'theme' => $theme];

        return (bool) $this->mp->messages->setShareTheme(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.getShareThemeBackdrops parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getShareThemeBackdrops.html
     *
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ShareThemeBackdrops
     */
    public function getShareThemeBackdrops(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdrops
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getShareThemeBackdrops(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ShareThemeBackdrops::class);
    }

    /**
     * messages.getBotWidgetQueryAnswer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getBotWidgetQueryAnswer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\WidgetQueryType|array $query_type
     * @param int|null $msg_id
     * @param string|null $data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotWidgetQueryAnswer
     */
    public function getBotWidgetQueryAnswer(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType|array $query_type,
        int|null $msg_id = null,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotWidgetQueryAnswer
    {
        $_args = ['peer' => $peer, 'query_type' => $query_type];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->messages->getBotWidgetQueryAnswer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotWidgetQueryAnswer::class);
    }

    /**
     * messages.setBotWidgetQueryAnswer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.setBotWidgetQueryAnswer.html
     *
     * @param int|null $query_id
     * @param string|null $result
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotWidgetQueryAnswer(
        int|null $query_id = null,
        string|null $result = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($result !== null) {
            $_args['result'] = $result;
        }

        return (bool) $this->mp->messages->setBotWidgetQueryAnswer(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.editMessageWidgetData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editMessageWidgetData.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $id
     * @param string|null $public_data
     * @param string|null $chat_data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editMessageWidgetData(
        int|string|array|object $peer,
        int|null $id = null,
        string|null $public_data = null,
        string|null $chat_data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($public_data !== null) {
            $_args['public_data'] = $public_data;
        }
        if ($chat_data !== null) {
            $_args['chat_data'] = $chat_data;
        }

        return Hydrator::object($this->mp->messages->editMessageWidgetData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * messages.editInlineBotMessageWidgetData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editInlineBotMessageWidgetData.html
     *
     * @param Type\InputBotInlineMessageID|array $id
     * @param string|null $public_data
     * @param string|null $chat_data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editInlineBotMessageWidgetData(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID|array $id,
        string|null $public_data = null,
        string|null $chat_data = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['id' => $id];
        if ($public_data !== null) {
            $_args['public_data'] = $public_data;
        }
        if ($chat_data !== null) {
            $_args['chat_data'] = $chat_data;
        }

        return (bool) $this->mp->messages->editInlineBotMessageWidgetData(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.editWidgetData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.editWidgetData.html
     *
     * @param int|null $widget_id
     * @param string|null $public_data
     * @param int|null $cache_time
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editWidgetData(
        int|null $widget_id = null,
        string|null $public_data = null,
        int|null $cache_time = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($widget_id !== null) {
            $_args['widget_id'] = $widget_id;
        }
        if ($public_data !== null) {
            $_args['public_data'] = $public_data;
        }
        if ($cache_time !== null) {
            $_args['cache_time'] = $cache_time;
        }

        return (bool) $this->mp->messages->editWidgetData(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.getWidgetPublicData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getWidgetPublicData.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $msg_id
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\WidgetPublicData
     */
    public function getWidgetPublicData(
        int|string|array|object $peer,
        int|null $msg_id = null,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WidgetPublicData
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->messages->getWidgetPublicData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WidgetPublicData::class);
    }

    /**
     * messages.transcribeAudioFile parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.transcribeAudioFile.html
     *
     * @param Type\InputFile|string|array|object $file
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\TranscribedAudio
     */
    public function transcribeAudioFile(
        string|array|object $file,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranscribedAudio
    {
        $_args = ['file' => $file];

        return Hydrator::object($this->mp->messages->transcribeAudioFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\TranscribedAudio::class);
    }

    /**
     * messages.getTranscriptionLangs parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getTranscriptionLangs.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<string>
     */
    public function getTranscriptionLangs(
        int|string|array|object|null $peer = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }

        return (array) Hydrator::deep($this->mp->messages->getTranscriptionLangs(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * messages.inviteUsersToBot parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.inviteUsersToBot.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param list<Type\InputUser>|null $users
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function inviteUsersToBot(
        int|string|array|object $bot,
        array|null $users = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($users !== null) {
            $_args['users'] = $users;
        }

        return (bool) $this->mp->messages->inviteUsersToBot(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.getTranscriptionModels parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getTranscriptionModels.html
     *
     * @param int|null $version
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\TranscriptionModel>
     */
    public function getTranscriptionModels(
        int|null $version = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($version !== null) {
            $_args['version'] = $version;
        }

        return Hydrator::list($this->mp->messages->getTranscriptionModels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionModel::class);
    }

    /**
     * messages.reportFeedEvents parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportFeedEvents.html
     *
     * @param list<Type\InputFeedEvent>|null $events
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportFeedEvents(
        array|null $events = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($events !== null) {
            $_args['events'] = $events;
        }

        return (bool) $this->mp->messages->reportFeedEvents(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.reportNotSpam parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.reportNotSpam.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reportNotSpam(
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->messages->reportNotSpam(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * messages.getVoipModels parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/messages.getVoipModels.html
     *
     * @param int|null $version
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\VoipModel>
     */
    public function getVoipModels(
        int|null $version = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($version !== null) {
            $_args['version'] = $version;
        }

        return Hydrator::list($this->mp->messages->getVoipModels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\VoipModel::class);
    }
}
