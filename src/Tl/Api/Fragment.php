<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "fragment" (layer 239), tipizzati. Wrapper di $api->fragment->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Fragment
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Fetch information about a [fragment collectible, see here
     *     »](https://core.telegram.org/api/fragment#fetching-info-about-fragment-collectibles) for
     *     more info on the full flow.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/fragment.getCollectibleInfo.html
     *
     * @param Type\InputCollectible|array $collectible Collectible to fetch info about.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Fragment\CollectibleInfo
     */
    public function getCollectibleInfo(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCollectible|array $collectible,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\CollectibleInfo
    {
        $_args = ['collectible' => $collectible];

        return Hydrator::object($this->mp->fragment->getCollectibleInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\CollectibleInfo::class);
    }

    /**
     * fragment.assignUsername parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/fragment.assignUsername.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param string|null $username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Fragment\AssignUsernameResult
     */
    public function assignUsername(
        int|string|array|object|null $peer = null,
        string|null $username = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\AssignUsernameResult
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return Hydrator::object($this->mp->fragment->assignUsername(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\AssignUsernameResult::class);
    }
}
