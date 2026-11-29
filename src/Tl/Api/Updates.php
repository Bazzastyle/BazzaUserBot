<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "updates" (layer 234), tipizzati. Wrapper di $api->updates->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Updates
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * You cannot use this method directly, please use the [event
     *     handler](https://docs.madelineproto.xyz/docs/UPDATES.html), instead.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/updates.getState.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates\State
     */
    public function getState(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State
    {
        $_args = [];

        return Hydrator::object($this->mp->updates->getState(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State::class);
    }

    /**
     * You cannot use this method directly, please use the [event
     *     handler](https://docs.madelineproto.xyz/docs/UPDATES.html), instead.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/updates.getDifference.html
     *
     * @param int|null $pts PTS, see [updates](https://core.telegram.org/api/updates).
     * @param int|null $pts_limit PTS limit
     * @param int|null $pts_total_limit For fast updating: if provided and `pts + pts_total_limit <
     *     remote pts`,
     *     [updates.differenceTooLong](https://docs.madelineproto.xyz/API_docs/constructors/updates.differenceTooLong.html)
     *     will be returned. Simply tells the server to not return the
     *     difference if it is bigger than `pts_total_limit` If the remote
     *     pts is too big (&gt; ~4000000), this field will default to
     *     1000000
     * @param int|null $date date, see [updates](https://core.telegram.org/api/updates).
     * @param int|null $qts QTS, see [updates](https://core.telegram.org/api/updates).
     * @param int|null $qts_limit QTS limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates\Difference
     */
    public function getDifference(
        int|null $pts = null,
        int|null $pts_limit = null,
        int|null $pts_total_limit = null,
        int|null $date = null,
        int|null $qts = null,
        int|null $qts_limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates\Difference
    {
        $_args = [];
        if ($pts !== null) {
            $_args['pts'] = $pts;
        }
        if ($pts_limit !== null) {
            $_args['pts_limit'] = $pts_limit;
        }
        if ($pts_total_limit !== null) {
            $_args['pts_total_limit'] = $pts_total_limit;
        }
        if ($date !== null) {
            $_args['date'] = $date;
        }
        if ($qts !== null) {
            $_args['qts'] = $qts;
        }
        if ($qts_limit !== null) {
            $_args['qts_limit'] = $qts_limit;
        }

        return Hydrator::object($this->mp->updates->getDifference(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates\Difference::class);
    }

    /**
     * You cannot use this method directly, please use the [event
     *     handler](https://docs.madelineproto.xyz/docs/UPDATES.html), instead.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/updates.getChannelDifference.html
     *
     * @param Type\InputChannel|int|string|array|object $channel The channel
     * @param Type\ChannelMessagesFilter|array $filter Messsage filter
     * @param bool|null $force Set to true to skip some possibly unneeded updates and reduce server-side
     *     load
     * @param int|null $pts Persistent timestamp (see [updates](https://core.telegram.org/api/updates))
     * @param int|null $limit How many updates to fetch, max `100000` Ordinary (non-bot) users are
     *     supposed to pass `10-100`
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates\ChannelDifference
     */
    public function getChannelDifference(
        int|string|array|object $channel,
        \Bazzastyle\BazzaUserBot\Tl\Type\ChannelMessagesFilter|array $filter,
        bool|null $force = null,
        int|null $pts = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates\ChannelDifference
    {
        $_args = ['channel' => $channel, 'filter' => $filter];
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($pts !== null) {
            $_args['pts'] = $pts;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->updates->getChannelDifference(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates\ChannelDifference::class);
    }
}
