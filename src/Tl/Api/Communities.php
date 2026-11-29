<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "communities" (layer 234), tipizzati. Wrapper di $api->communities->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Communities
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * communities.create parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.create.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $hidden
     * @param string|null $title
     * @param string|null $about
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function create(
        int|string|array|object $peer,
        bool|null $hidden = null,
        string|null $title = null,
        string|null $about = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer];
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($about !== null) {
            $_args['about'] = $about;
        }

        return Hydrator::object($this->mp->communities->create(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * communities.togglePeerLink parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.togglePeerLink.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $visible
     * @param bool|null $hidden
     * @param bool|null $deleted
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function togglePeerLink(
        int|string|array|object $community,
        int|string|array|object $peer,
        bool|null $visible = null,
        bool|null $hidden = null,
        bool|null $deleted = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['community' => $community, 'peer' => $peer];
        if ($visible !== null) {
            $_args['visible'] = $visible;
        }
        if ($hidden !== null) {
            $_args['hidden'] = $hidden;
        }
        if ($deleted !== null) {
            $_args['deleted'] = $deleted;
        }

        return (bool) $this->mp->communities->togglePeerLink(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * communities.getJoinedCommunities parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.getJoinedCommunities.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\Chats
     */
    public function getJoinedCommunities(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
    {
        $_args = [];

        return Hydrator::object($this->mp->communities->getJoinedCommunities(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats::class);
    }

    /**
     * communities.toggleCommunityCollapsedInDialogs parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.toggleCommunityCollapsedInDialogs.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param bool|null $collapsed
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function toggleCommunityCollapsedInDialogs(
        int|string|array|object $community,
        bool|null $collapsed = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['community' => $community];
        if ($collapsed !== null) {
            $_args['collapsed'] = $collapsed;
        }

        return Hydrator::object($this->mp->communities->toggleCommunityCollapsedInDialogs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * communities.getPeerLinkRequests parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.getPeerLinkRequests.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Communities\PeerLinkRequests
     */
    public function getPeerLinkRequests(
        int|string|array|object $community,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Communities\PeerLinkRequests
    {
        $_args = ['community' => $community];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->communities->getPeerLinkRequests(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Communities\PeerLinkRequests::class);
    }

    /**
     * communities.togglePeerLinkRequestApproval parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.togglePeerLinkRequestApproval.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $reject
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function togglePeerLinkRequestApproval(
        int|string|array|object $community,
        int|string|array|object $peer,
        bool|null $reject = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['community' => $community, 'peer' => $peer];
        if ($reject !== null) {
            $_args['reject'] = $reject;
        }

        return (bool) $this->mp->communities->togglePeerLinkRequestApproval(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * communities.toggleAllPeerLinkRequestApproval parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.toggleAllPeerLinkRequestApproval.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param bool|null $reject
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleAllPeerLinkRequestApproval(
        int|string|array|object $community,
        bool|null $reject = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['community' => $community];
        if ($reject !== null) {
            $_args['reject'] = $reject;
        }

        return (bool) $this->mp->communities->toggleAllPeerLinkRequestApproval(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * communities.toggleParticipantBanned parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.toggleParticipantBanned.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param Type\InputPeer|int|string|array|object $participant
     * @param bool|null $unban
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleParticipantBanned(
        int|string|array|object $community,
        int|string|array|object $participant,
        bool|null $unban = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['community' => $community, 'participant' => $participant];
        if ($unban !== null) {
            $_args['unban'] = $unban;
        }

        return (bool) $this->mp->communities->toggleParticipantBanned(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * communities.getParticipantJoinedChats parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/communities.getParticipantJoinedChats.html
     *
     * @param Type\InputChannel|int|string|array|object $community
     * @param Type\InputPeer|int|string|array|object $participant
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Communities\ParticipantJoinedChats
     */
    public function getParticipantJoinedChats(
        int|string|array|object $community,
        int|string|array|object $participant,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Communities\ParticipantJoinedChats
    {
        $_args = ['community' => $community, 'participant' => $participant];

        return Hydrator::object($this->mp->communities->getParticipantJoinedChats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Communities\ParticipantJoinedChats::class);
    }
}
