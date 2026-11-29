<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "stats" (layer 234), tipizzati. Wrapper di $api->stats->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Stats
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Get [channel statistics](https://core.telegram.org/api/stats)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getBroadcastStats.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel
     * @param bool|null $dark Whether to enable dark theme for graph colors
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\BroadcastStats
     */
    public function getBroadcastStats(
        int|string|array|object $channel,
        bool|null $dark = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\BroadcastStats
    {
        $_args = ['channel' => $channel];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }

        return Hydrator::object($this->mp->stats->getBroadcastStats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\BroadcastStats::class);
    }

    /**
     * Load [channel statistics graph](https://core.telegram.org/api/stats) asynchronously
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.loadAsyncGraph.html
     *
     * @param string|null $token Graph token from
     *     [statsGraphAsync](https://docs.madelineproto.xyz/API_docs/constructors/statsGraphAsync.html)
     *     constructor
     * @param int|null $x Zoom value, if required
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\StatsGraph
     */
    public function loadAsyncGraph(
        string|null $token = null,
        int|null $x = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph
    {
        $_args = [];
        if ($token !== null) {
            $_args['token'] = $token;
        }
        if ($x !== null) {
            $_args['x'] = $x;
        }

        return Hydrator::object($this->mp->stats->loadAsyncGraph(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class);
    }

    /**
     * Get [supergroup statistics](https://core.telegram.org/api/stats)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getMegagroupStats.html
     *
     * @param Type\InputChannel|int|string|array|object $channel [Supergroup
     *     ID](https://core.telegram.org/api/channel)
     * @param bool|null $dark Whether to enable dark theme for graph colors
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\MegagroupStats
     */
    public function getMegagroupStats(
        int|string|array|object $channel,
        bool|null $dark = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\MegagroupStats
    {
        $_args = ['channel' => $channel];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }

        return Hydrator::object($this->mp->stats->getMegagroupStats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\MegagroupStats::class);
    }

    /**
     * Obtains a list of messages, indicating to which other public channels was a channel message
     *     forwarded.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getMessagePublicForwards.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Source channel
     * @param int|null $msg_id Source message ID
     * @param string|null $offset Offset for [pagination](https://core.telegram.org/api/offsets), empty
     *     string on first call, then use the `next_offset` field of the returned
     *     constructor (if present, otherwise no more results are available).
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\PublicForwards
     */
    public function getMessagePublicForwards(
        int|string|array|object $channel,
        int|null $msg_id = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PublicForwards
    {
        $_args = ['channel' => $channel];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stats->getMessagePublicForwards(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PublicForwards::class);
    }

    /**
     * Get [message statistics](https://core.telegram.org/api/stats)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getMessageStats.html
     *
     * @param Type\InputChannel|int|string|array|object $channel Channel ID
     * @param bool|null $dark Whether to enable dark theme for graph colors
     * @param int|null $msg_id Message ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\MessageStats
     */
    public function getMessageStats(
        int|string|array|object $channel,
        bool|null $dark = null,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\MessageStats
    {
        $_args = ['channel' => $channel];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->stats->getMessageStats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\MessageStats::class);
    }

    /**
     * Get [statistics](https://core.telegram.org/api/stats) for a certain
     *     [story](https://core.telegram.org/api/stories).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getStoryStats.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer that posted the story
     * @param bool|null $dark Whether to enable the dark theme for graph colors
     * @param int|null $id Story ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\StoryStats
     */
    public function getStoryStats(
        int|string|array|object $peer,
        bool|null $dark = null,
        int|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\StoryStats
    {
        $_args = ['peer' => $peer];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->stats->getStoryStats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\StoryStats::class);
    }

    /**
     * Obtain forwards of a [story](https://core.telegram.org/api/stories) as a message to public
     *     chats and reposts by public channels.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getStoryPublicForwards.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where the story was originally posted
     * @param int|null $id [Story](https://core.telegram.org/api/stories) ID
     * @param string|null $offset Offset for pagination, from
     *     [stats.PublicForwards](https://docs.madelineproto.xyz/API_docs/constructors/stats.publicForwards.html).`next_offset`.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\PublicForwards
     */
    public function getStoryPublicForwards(
        int|string|array|object $peer,
        int|null $id = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PublicForwards
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->stats->getStoryPublicForwards(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PublicForwards::class);
    }

    /**
     * stats.getPollStats parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stats.getPollStats.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $dark
     * @param int|null $msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stats\PollStats
     */
    public function getPollStats(
        int|string|array|object $peer,
        bool|null $dark = null,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PollStats
    {
        $_args = ['peer' => $peer];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->stats->getPollStats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PollStats::class);
    }
}
