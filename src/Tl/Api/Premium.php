<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "premium" (layer 234), tipizzati. Wrapper di $api->premium->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Premium
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Obtains info about the boosts that were applied to a certain channel or supergroup (admins
     *     only)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/premium.getBoostsList.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The channel/supergroup
     * @param bool|null $gifts Whether to return only info about boosts received from [gift codes and
     *     giveaways created by the channel/supergroup
     *     »](https://core.telegram.org/api/giveaways)
     * @param string|null $offset Offset for pagination, obtained from
     *     [premium.boostsList](https://docs.madelineproto.xyz/API_docs/constructors/premium.boostsList.html).`next_offset`
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Premium\BoostsList
     */
    public function getBoostsList(
        int|string|array|object $peer,
        bool|null $gifts = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsList
    {
        $_args = ['peer' => $peer];
        if ($gifts !== null) {
            $_args['gifts'] = $gifts;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->premium->getBoostsList(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsList::class);
    }

    /**
     * Obtain which peers are we currently [boosting](https://core.telegram.org/api/boost), and how
     *     many [boost slots](https://core.telegram.org/api/boost) we have left.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/premium.getMyBoosts.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Premium\MyBoosts
     */
    public function getMyBoosts(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Premium\MyBoosts
    {
        $_args = [];

        return Hydrator::object($this->mp->premium->getMyBoosts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Premium\MyBoosts::class);
    }

    /**
     * Apply one or more [boosts »](https://core.telegram.org/api/boost) to a peer.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/premium.applyBoost.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer to boost.
     * @param list<int>|null $slots Which [boost slots](https://core.telegram.org/api/boost) to assign
     *     to this peer.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Premium\MyBoosts
     */
    public function applyBoost(
        int|string|array|object $peer,
        array|null $slots = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Premium\MyBoosts
    {
        $_args = ['peer' => $peer];
        if ($slots !== null) {
            $_args['slots'] = $slots;
        }

        return Hydrator::object($this->mp->premium->applyBoost(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Premium\MyBoosts::class);
    }

    /**
     * Gets the current [number of boosts](https://core.telegram.org/api/boost) of a
     *     channel/supergroup.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/premium.getBoostsStatus.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Premium\BoostsStatus
     */
    public function getBoostsStatus(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsStatus
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->premium->getBoostsStatus(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsStatus::class);
    }

    /**
     * Returns the lists of boost that were applied to a channel/supergroup by a specific user
     *     (admins only)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/premium.getUserBoosts.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The channel/supergroup
     * @param Type\InputUser|int|string|array|object $user_id The user
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Premium\BoostsList
     */
    public function getUserBoosts(
        int|string|array|object $peer,
        int|string|array|object $user_id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsList
    {
        $_args = ['peer' => $peer, 'user_id' => $user_id];

        return Hydrator::object($this->mp->premium->getUserBoosts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsList::class);
    }
}
