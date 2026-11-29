<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "phone" (layer 234), tipizzati. Wrapper di $api->phone->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Phone
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Get phone call configuration to be passed to libtgvoip's shared config
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getCallConfig.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\DataJSON
     */
    public function getCallConfig(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON
    {
        $_args = [];

        return Hydrator::object($this->mp->phone->getCallConfig(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class);
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz#calls for more info
     *     on handling calls
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.requestCall.html
     *
     * @param Type\InputUser|int|string|array|object $user_id Destination of the phone call
     * @param Type\PhoneCallProtocol|array $protocol Phone call settings
     * @param bool|null $video Whether to start a video call
     * @param string|null $g_a_hash [Parameter for E2E encryption key exchange
     *     »](https://core.telegram.org/api/end-to-end/voice-calls)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\PhoneCall
     */
    public function requestCall(
        int|string|array|object $user_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol|array $protocol,
        bool|null $video = null,
        string|null $g_a_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall
    {
        $_args = ['user_id' => $user_id, 'protocol' => $protocol];
        if ($video !== null) {
            $_args['video'] = $video;
        }
        if ($g_a_hash !== null) {
            $_args['g_a_hash'] = $g_a_hash;
        }

        return Hydrator::object($this->mp->phone->requestCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall::class);
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz#calls for more info
     *     on handling calls
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.acceptCall.html
     *
     * @param Type\InputPhoneCall|array $peer The call to accept
     * @param Type\PhoneCallProtocol|array $protocol Phone call settings
     * @param string|null $g_b [Parameter for E2E encryption key exchange
     *     »](https://core.telegram.org/api/end-to-end/voice-calls)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\PhoneCall
     */
    public function acceptCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol|array $protocol,
        string|null $g_b = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall
    {
        $_args = ['peer' => $peer, 'protocol' => $protocol];
        if ($g_b !== null) {
            $_args['g_b'] = $g_b;
        }

        return Hydrator::object($this->mp->phone->acceptCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall::class);
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz#calls for more info
     *     on handling calls
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.confirmCall.html
     *
     * @param Type\InputPhoneCall|array $peer The phone call
     * @param Type\PhoneCallProtocol|array $protocol Phone call settings
     * @param string|null $g_a [Parameter for E2E encryption key exchange
     *     »](https://core.telegram.org/api/end-to-end/voice-calls)
     * @param int|null $key_fingerprint
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\PhoneCall
     */
    public function confirmCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol|array $protocol,
        string|null $g_a = null,
        int|null $key_fingerprint = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall
    {
        $_args = ['peer' => $peer, 'protocol' => $protocol];
        if ($g_a !== null) {
            $_args['g_a'] = $g_a;
        }
        if ($key_fingerprint !== null) {
            $_args['key_fingerprint'] = $key_fingerprint;
        }

        return Hydrator::object($this->mp->phone->confirmCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\PhoneCall::class);
    }

    /**
     * Optional: notify the server that the user is currently busy in a call: this will
     *     automatically refuse all incoming phone calls until the current phone call is ended.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.receivedCall.html
     *
     * @param Type\InputPhoneCall|array $peer The phone call we're currently in
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function receivedCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->phone->receivedCall(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * You cannot use this method directly, see https://docs.madelineproto.xyz#calls for more info
     *     on handling calls
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.discardCall.html
     *
     * @param Type\InputPhoneCall|array $peer The phone call
     * @param Type\PhoneCallDiscardReason|array $reason Why was the call discarded
     * @param bool|null $video Whether this is a video call
     * @param int|null $duration Call duration
     * @param int|null $connection_id Preferred libtgvoip relay ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function discardCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason|array $reason,
        bool|null $video = null,
        int|null $duration = null,
        int|null $connection_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'reason' => $reason];
        if ($video !== null) {
            $_args['video'] = $video;
        }
        if ($duration !== null) {
            $_args['duration'] = $duration;
        }
        if ($connection_id !== null) {
            $_args['connection_id'] = $connection_id;
        }

        return Hydrator::object($this->mp->phone->discardCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Rate a call, returns info about the rating message sent to the official VoIP bot.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.setCallRating.html
     *
     * @param Type\InputPhoneCall|array $peer The call to rate
     * @param bool|null $user_initiative Whether the user decided on their own initiative to rate the
     *     call
     * @param int|null $rating Rating in `1-5` stars
     * @param string|null $comment An additional comment
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function setCallRating(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        bool|null $user_initiative = null,
        int|null $rating = null,
        string|null $comment = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($user_initiative !== null) {
            $_args['user_initiative'] = $user_initiative;
        }
        if ($rating !== null) {
            $_args['rating'] = $rating;
        }
        if ($comment !== null) {
            $_args['comment'] = $comment;
        }

        return Hydrator::object($this->mp->phone->setCallRating(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Send phone call debug data to server
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.saveCallDebug.html
     *
     * @param Type\InputPhoneCall|array $peer Phone call
     * @param Type\DataJSON|array $debug Debug statistics obtained from libtgvoip
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveCallDebug(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $debug,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'debug' => $debug];

        return (bool) $this->mp->phone->saveCallDebug(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Send VoIP signaling data
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.sendSignalingData.html
     *
     * @param Type\InputPhoneCall|array $peer Phone call
     * @param string|null $data Signaling payload
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function sendSignalingData(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        string|null $data = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return (bool) $this->mp->phone->sendSignalingData(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Create a group call or livestream
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.createGroupCall.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Associate the group call or livestream to the
     *     provided
     *     [group/supergroup/channel](https://core.telegram.org/api/channel)
     * @param bool|null $rtmp_stream Whether RTMP stream support should be enabled: only the
     *     [group/supergroup/channel](https://core.telegram.org/api/channel)
     *     owner can use this flag.
     * @param string|null $title Call title
     * @param int|null $schedule_date For scheduled group call or livestreams, the absolute date when
     *     the group call will start
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function createGroupCall(
        int|string|array|object $peer,
        bool|null $rtmp_stream = null,
        string|null $title = null,
        int|null $schedule_date = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($rtmp_stream !== null) {
            $_args['rtmp_stream'] = $rtmp_stream;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($schedule_date !== null) {
            $_args['schedule_date'] = $schedule_date;
        }

        return Hydrator::object($this->mp->phone->createGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Join a group call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.joinGroupCall.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param Type\InputPeer|int|string|array|object $join_as Join the group call, presenting yourself
     *     as the specified user/channel
     * @param Type\DataJSON|array $params WebRTC parameters
     * @param bool|null $muted If set, the user will be muted by default upon joining.
     * @param bool|null $video_stopped If set, the user's video will be disabled by default upon
     *     joining.
     * @param string|null $invite_hash The invitation hash from the [invite link
     *     »](https://core.telegram.org/api/links#video-chat-livestream-links),
     *     if provided allows speaking in a livestream or muted group chat.
     * @param string|null $public_key For conference calls, your public key.
     * @param string|null $block The [block containing an appropriate e2e.chain.changeSetGroupState
     *     event](https://core.telegram.org/api/end-to-end/group-calls).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function joinGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|string|array|object $join_as,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $params,
        bool|null $muted = null,
        bool|null $video_stopped = null,
        string|null $invite_hash = null,
        string|null $public_key = null,
        string|null $block = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call, 'join_as' => $join_as, 'params' => $params];
        if ($muted !== null) {
            $_args['muted'] = $muted;
        }
        if ($video_stopped !== null) {
            $_args['video_stopped'] = $video_stopped;
        }
        if ($invite_hash !== null) {
            $_args['invite_hash'] = $invite_hash;
        }
        if ($public_key !== null) {
            $_args['public_key'] = $public_key;
        }
        if ($block !== null) {
            $_args['block'] = $block;
        }

        return Hydrator::object($this->mp->phone->joinGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Leave a group call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.leaveGroupCall.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param int|null $source Your source ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function leaveGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|null $source = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($source !== null) {
            $_args['source'] = $source;
        }

        return Hydrator::object($this->mp->phone->leaveGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Invite a set of users to a group call.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.inviteToGroupCall.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param list<Type\InputUser>|null $users The users to invite.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function inviteToGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array|null $users = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($users !== null) {
            $_args['users'] = $users;
        }

        return Hydrator::object($this->mp->phone->inviteToGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Terminate a group call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.discardGroupCall.html
     *
     * @param Type\InputGroupCall|array $call The group call to terminate
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function discardGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];

        return Hydrator::object($this->mp->phone->discardGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Change group call settings
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.toggleGroupCallSettings.html
     *
     * @param Type\InputGroupCall|array $call Group call
     * @param bool|null $reset_invite_hash Invalidate existing invite links
     * @param bool|null $join_muted Whether all users will that join this group call are muted by
     *     default upon joining the group call
     * @param bool|null $messages_enabled
     * @param int|null $send_paid_messages_stars
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleGroupCallSettings(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        bool|null $reset_invite_hash = null,
        bool|null $join_muted = null,
        bool|null $messages_enabled = null,
        int|null $send_paid_messages_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($reset_invite_hash !== null) {
            $_args['reset_invite_hash'] = $reset_invite_hash;
        }
        if ($join_muted !== null) {
            $_args['join_muted'] = $join_muted;
        }
        if ($messages_enabled !== null) {
            $_args['messages_enabled'] = $messages_enabled;
        }
        if ($send_paid_messages_stars !== null) {
            $_args['send_paid_messages_stars'] = $send_paid_messages_stars;
        }

        return Hydrator::object($this->mp->phone->toggleGroupCallSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get info about a group call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCall.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\GroupCall
     */
    public function getGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCall
    {
        $_args = ['call' => $call];
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->phone->getGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCall::class);
    }

    /**
     * Get group call participants
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupParticipants.html
     *
     * @param Type\InputGroupCall|array $call Group call
     * @param list<Type\InputPeer>|null $ids If specified, will fetch group participant info about the
     *     specified peers
     * @param list<int>|null $sources If specified, will fetch group participant info about the
     *     specified WebRTC source IDs
     * @param string|null $offset Offset for results, taken from the `next_offset` field of
     *     [phone.groupParticipants](https://docs.madelineproto.xyz/API_docs/constructors/phone.groupParticipants.html),
     *     initially an empty string. Note: if no more results are available, the
     *     method call will return an empty `next_offset`; thus, avoid providing
     *     the `next_offset` returned in
     *     [phone.groupParticipants](https://docs.madelineproto.xyz/API_docs/constructors/phone.groupParticipants.html)
     *     if it is empty, to avoid an infinite loop.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\GroupParticipants
     */
    public function getGroupParticipants(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array|null $ids = null,
        array|null $sources = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupParticipants
    {
        $_args = ['call' => $call];
        if ($ids !== null) {
            $_args['ids'] = $ids;
        }
        if ($sources !== null) {
            $_args['sources'] = $sources;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->phone->getGroupParticipants(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupParticipants::class);
    }

    /**
     * Check whether the group call Server Forwarding Unit is currently receiving the streams with
     *     the specified WebRTC source IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.checkGroupCall.html
     *
     * @param Type\InputGroupCall|array $call Group call
     * @param list<int>|null $sources Source IDs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function checkGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array|null $sources = null,
        array $_extra = [],
    ): array
    {
        $_args = ['call' => $call];
        if ($sources !== null) {
            $_args['sources'] = $sources;
        }

        return (array) Hydrator::deep($this->mp->phone->checkGroupCall(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Start or stop recording a group call: the recorded audio and video streams will be
     *     automatically sent to `Saved messages` (the chat with ourselves).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.toggleGroupCallRecord.html
     *
     * @param Type\InputGroupCall|array $call The group call or livestream
     * @param bool|null $start Whether to start or stop recording
     * @param bool|null $video Whether to also record video streams
     * @param string|null $title Recording title
     * @param bool|null $video_portrait If video stream recording is enabled, whether to record in
     *     portrait or landscape mode
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleGroupCallRecord(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        bool|null $start = null,
        bool|null $video = null,
        string|null $title = null,
        bool|null $video_portrait = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($start !== null) {
            $_args['start'] = $start;
        }
        if ($video !== null) {
            $_args['video'] = $video;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($video_portrait !== null) {
            $_args['video_portrait'] = $video_portrait;
        }

        return Hydrator::object($this->mp->phone->toggleGroupCallRecord(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Edit information about a given group call participant
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.editGroupCallParticipant.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param Type\InputPeer|int|string|array|object $participant The group call participant (can also
     *     be the user itself)
     * @param bool|null $muted Whether to mute or unmute the specified participant
     * @param int|null $volume New volume
     * @param bool|null $raise_hand Raise or lower hand
     * @param bool|null $video_stopped Start or stop the video stream
     * @param bool|null $video_paused Pause or resume the video stream
     * @param bool|null $presentation_paused Pause or resume the screen sharing stream
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editGroupCallParticipant(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|string|array|object $participant,
        bool|null $muted = null,
        int|null $volume = null,
        bool|null $raise_hand = null,
        bool|null $video_stopped = null,
        bool|null $video_paused = null,
        bool|null $presentation_paused = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call, 'participant' => $participant];
        if ($muted !== null) {
            $_args['muted'] = $muted;
        }
        if ($volume !== null) {
            $_args['volume'] = $volume;
        }
        if ($raise_hand !== null) {
            $_args['raise_hand'] = $raise_hand;
        }
        if ($video_stopped !== null) {
            $_args['video_stopped'] = $video_stopped;
        }
        if ($video_paused !== null) {
            $_args['video_paused'] = $video_paused;
        }
        if ($presentation_paused !== null) {
            $_args['presentation_paused'] = $presentation_paused;
        }

        return Hydrator::object($this->mp->phone->editGroupCallParticipant(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Edit the title of a group call or livestream
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.editGroupCallTitle.html
     *
     * @param Type\InputGroupCall|array $call Group call
     * @param string|null $title New title
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editGroupCallTitle(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        string|null $title = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return Hydrator::object($this->mp->phone->editGroupCallTitle(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get a list of peers that can be used to join a group call, presenting yourself as a specific
     *     user/channel.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallJoinAs.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The dialog whose group call or livestream
     *     we're trying to join
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\JoinAsPeers
     */
    public function getGroupCallJoinAs(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\JoinAsPeers
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->phone->getGroupCallJoinAs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\JoinAsPeers::class);
    }

    /**
     * Get an [invite link](https://core.telegram.org/api/links#video-chat-livestream-links) for a
     *     group call or livestream
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.exportGroupCallInvite.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param bool|null $can_self_unmute For livestreams or muted group chats, if set, users that join
     *     using this link will be able to speak without explicitly
     *     requesting permission by (for example by raising their hand).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\ExportedGroupCallInvite
     */
    public function exportGroupCallInvite(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        bool|null $can_self_unmute = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\ExportedGroupCallInvite
    {
        $_args = ['call' => $call];
        if ($can_self_unmute !== null) {
            $_args['can_self_unmute'] = $can_self_unmute;
        }

        return Hydrator::object($this->mp->phone->exportGroupCallInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\ExportedGroupCallInvite::class);
    }

    /**
     * Subscribe or unsubscribe to a scheduled group call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.toggleGroupCallStartSubscription.html
     *
     * @param Type\InputGroupCall|array $call Scheduled group call
     * @param bool|null $subscribed Enable or disable subscription
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleGroupCallStartSubscription(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        bool|null $subscribed = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($subscribed !== null) {
            $_args['subscribed'] = $subscribed;
        }

        return Hydrator::object($this->mp->phone->toggleGroupCallStartSubscription(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Start a scheduled group call.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.startScheduledGroupCall.html
     *
     * @param Type\InputGroupCall|array $call The scheduled group call
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function startScheduledGroupCall(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];

        return Hydrator::object($this->mp->phone->startScheduledGroupCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Set the default peer that will be used to join a group call in a specific dialog.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.saveDefaultGroupCallJoinAs.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The dialog
     * @param Type\InputPeer|int|string|array|object $join_as The default peer that will be used to join
     *     group calls in this dialog, presenting
     *     yourself as a specific user/channel.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveDefaultGroupCallJoinAs(
        int|string|array|object $peer,
        int|string|array|object $join_as,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'join_as' => $join_as];

        return (bool) $this->mp->phone->saveDefaultGroupCallJoinAs(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Start screen sharing in a call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.joinGroupCallPresentation.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param Type\DataJSON|array $params WebRTC parameters
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function joinGroupCallPresentation(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $params,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call, 'params' => $params];

        return Hydrator::object($this->mp->phone->joinGroupCallPresentation(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Stop screen sharing in a group call
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.leaveGroupCallPresentation.html
     *
     * @param Type\InputGroupCall|array $call The group call
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function leaveGroupCallPresentation(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];

        return Hydrator::object($this->mp->phone->leaveGroupCallPresentation(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get info about RTMP streams in a group call or livestream.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallStreamChannels.html
     *
     * @param Type\InputGroupCall|array $call Group call or livestream
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\GroupCallStreamChannels
     */
    public function getGroupCallStreamChannels(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStreamChannels
    {
        $_args = ['call' => $call];

        return Hydrator::object($this->mp->phone->getGroupCallStreamChannels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStreamChannels::class);
    }

    /**
     * Get RTMP URL and stream key for RTMP livestreams. Can be used even before creating the actual
     *     RTMP livestream with
     *     [phone.createGroupCall](https://docs.madelineproto.xyz/API_docs/methods/phone.createGroupCall.html)
     *     (the `rtmp_stream` flag must be set).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallStreamRtmpUrl.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer to livestream into
     * @param bool|null $live_story
     * @param bool|null $revoke Whether to revoke the previous stream key or simply return the existing
     *     one
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\GroupCallStreamRtmpUrl
     */
    public function getGroupCallStreamRtmpUrl(
        int|string|array|object $peer,
        bool|null $live_story = null,
        bool|null $revoke = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStreamRtmpUrl
    {
        $_args = ['peer' => $peer];
        if ($live_story !== null) {
            $_args['live_story'] = $live_story;
        }
        if ($revoke !== null) {
            $_args['revoke'] = $revoke;
        }

        return Hydrator::object($this->mp->phone->getGroupCallStreamRtmpUrl(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStreamRtmpUrl::class);
    }

    /**
     * Save phone call debug information
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.saveCallLog.html
     *
     * @param Type\InputPhoneCall|array $peer Phone call
     * @param Type\InputFile|string|array|object $file Logs
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveCallLog(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoneCall|array $peer,
        string|array|object $file,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer, 'file' => $file];

        return (bool) $this->mp->phone->saveCallLog(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Create and optionally join a new conference call.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.createConferenceCall.html
     *
     * @param bool|null $muted If set, mute our microphone when joining the call (can only be used if
     *     `join` is set).
     * @param bool|null $video_stopped If set, our video stream is disabled (can only be used if `join`
     *     is set).
     * @param bool|null $join If set, also join the call, otherwise just create the call link.
     * @param string|null $public_key Public key (can only be used if `join` is set).
     * @param string|null $block Initial blockchain block (can only be used if `join` is set).
     * @param Type\DataJSON|array|null $params Parameters from tgcalls (can only be used if `join` is
     *     set).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function createConferenceCall(
        bool|null $muted = null,
        bool|null $video_stopped = null,
        bool|null $join = null,
        string|null $public_key = null,
        string|null $block = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $params = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($muted !== null) {
            $_args['muted'] = $muted;
        }
        if ($video_stopped !== null) {
            $_args['video_stopped'] = $video_stopped;
        }
        if ($join !== null) {
            $_args['join'] = $join;
        }
        if ($public_key !== null) {
            $_args['public_key'] = $public_key;
        }
        if ($block !== null) {
            $_args['block'] = $block;
        }
        if ($params !== null) {
            $_args['params'] = $params;
        }

        return Hydrator::object($this->mp->phone->createConferenceCall(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Remove participants from a conference call.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.deleteConferenceCallParticipants.html
     *
     * @param Type\InputGroupCall|array $call The conference call.
     * @param bool|null $only_left Whether this is a removal of members that already left the conference
     *     call.
     * @param bool|null $kick Whether this is a forced removal of active members in a conference call.
     * @param list<int>|null $ids IDs of users to remove.
     * @param string|null $block The [block containing an appropriate e2e.chain.changeSetGroupState
     *     event](https://core.telegram.org/api/end-to-end/group-calls)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteConferenceCallParticipants(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        bool|null $only_left = null,
        bool|null $kick = null,
        array|null $ids = null,
        string|null $block = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($only_left !== null) {
            $_args['only_left'] = $only_left;
        }
        if ($kick !== null) {
            $_args['kick'] = $kick;
        }
        if ($ids !== null) {
            $_args['ids'] = $ids;
        }
        if ($block !== null) {
            $_args['block'] = $block;
        }

        return Hydrator::object($this->mp->phone->deleteConferenceCallParticipants(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Broadcast a blockchain block to all members of a conference call, see [here
     *     »](https://core.telegram.org/api/end-to-end/group-calls) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.sendConferenceCallBroadcast.html
     *
     * @param Type\InputGroupCall|array $call The conference where to broadcast the block.
     * @param string|null $block The block to broadcast.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendConferenceCallBroadcast(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        string|null $block = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($block !== null) {
            $_args['block'] = $block;
        }

        return Hydrator::object($this->mp->phone->sendConferenceCallBroadcast(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Invite a user to a conference call.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.inviteConferenceCallParticipant.html
     *
     * @param Type\InputGroupCall|array $call The conference call.
     * @param Type\InputUser|int|string|array|object $user_id The user to invite.
     * @param bool|null $video Invite the user to also turn on their video feed.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function inviteConferenceCallParticipant(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|string|array|object $user_id,
        bool|null $video = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call, 'user_id' => $user_id];
        if ($video !== null) {
            $_args['video'] = $video;
        }

        return Hydrator::object($this->mp->phone->inviteConferenceCallParticipant(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Declines a conference call invite.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.declineConferenceCallInvite.html
     *
     * @param int|null $msg_id The ID of the
     *     [messageActionConferenceCall](https://docs.madelineproto.xyz/API_docs/constructors/messageActionConferenceCall.html)
     *     to decline.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function declineConferenceCallInvite(
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->phone->declineConferenceCallInvite(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Fetch the blocks of a [conference blockchain
     *     »](https://core.telegram.org/api/end-to-end/group-calls).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallChainBlocks.html
     *
     * @param Type\InputGroupCall|array $call The conference.
     * @param int|null $sub_chain_id Subchain ID.
     * @param int|null $offset Offset for pagination.
     * @param int|null $limit Maximum number of blocks to return in this call, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getGroupCallChainBlocks(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|null $sub_chain_id = null,
        int|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($sub_chain_id !== null) {
            $_args['sub_chain_id'] = $sub_chain_id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->phone->getGroupCallChainBlocks(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * phone.sendGroupCallMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.sendGroupCallMessage.html
     *
     * @param Type\InputGroupCall|array $call
     * @param Type\TextWithEntities|array $message
     * @param int|null $allow_paid_stars
     * @param Type\InputPeer|int|string|array|object|null $send_as
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendGroupCallMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array $message,
        int|null $allow_paid_stars = null,
        int|string|array|object|null $send_as = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call, 'message' => $message];
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }
        if ($send_as !== null) {
            $_args['send_as'] = $send_as;
        }

        return Hydrator::object($this->mp->phone->sendGroupCallMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * phone.sendGroupCallEncryptedMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.sendGroupCallEncryptedMessage.html
     *
     * @param Type\InputGroupCall|array $call
     * @param string|null $encrypted_message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function sendGroupCallEncryptedMessage(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        string|null $encrypted_message = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['call' => $call];
        if ($encrypted_message !== null) {
            $_args['encrypted_message'] = $encrypted_message;
        }

        return (bool) $this->mp->phone->sendGroupCallEncryptedMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * phone.deleteGroupCallMessages parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.deleteGroupCallMessages.html
     *
     * @param Type\InputGroupCall|array $call
     * @param bool|null $report_spam
     * @param list<int>|null $messages
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteGroupCallMessages(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        bool|null $report_spam = null,
        array|null $messages = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call];
        if ($report_spam !== null) {
            $_args['report_spam'] = $report_spam;
        }
        if ($messages !== null) {
            $_args['messages'] = $messages;
        }

        return Hydrator::object($this->mp->phone->deleteGroupCallMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * phone.deleteGroupCallParticipantMessages parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.deleteGroupCallParticipantMessages.html
     *
     * @param Type\InputGroupCall|array $call
     * @param Type\InputPeer|int|string|array|object $participant
     * @param bool|null $report_spam
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function deleteGroupCallParticipantMessages(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|string|array|object $participant,
        bool|null $report_spam = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['call' => $call, 'participant' => $participant];
        if ($report_spam !== null) {
            $_args['report_spam'] = $report_spam;
        }

        return Hydrator::object($this->mp->phone->deleteGroupCallParticipantMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * phone.getGroupCallStars parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallStars.html
     *
     * @param Type\InputGroupCall|array $call
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Phone\GroupCallStars
     */
    public function getGroupCallStars(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStars
    {
        $_args = ['call' => $call];

        return Hydrator::object($this->mp->phone->getGroupCallStars(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Phone\GroupCallStars::class);
    }

    /**
     * phone.saveDefaultSendAs parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/phone.saveDefaultSendAs.html
     *
     * @param Type\InputGroupCall|array $call
     * @param Type\InputPeer|int|string|array|object $send_as
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveDefaultSendAs(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall|array $call,
        int|string|array|object $send_as,
        array $_extra = [],
    ): bool
    {
        $_args = ['call' => $call, 'send_as' => $send_as];

        return (bool) $this->mp->phone->saveDefaultSendAs(...Hydrator::toWire($_args + $_extra));
    }
}
