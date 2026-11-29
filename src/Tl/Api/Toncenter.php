<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "toncenter" (layer 234), tipizzati. Wrapper di $api->toncenter->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Toncenter
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * toncenter.performApiRequest parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/toncenter.performApiRequest.html
     *
     * @param bool|null $post
     * @param string|null $endpoint
     * @param string|null $query
     * @param string|null $payload
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Toncenter\ApiResponse
     */
    public function performApiRequest(
        bool|null $post = null,
        string|null $endpoint = null,
        string|null $query = null,
        string|null $payload = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Toncenter\ApiResponse
    {
        $_args = [];
        if ($post !== null) {
            $_args['post'] = $post;
        }
        if ($endpoint !== null) {
            $_args['endpoint'] = $endpoint;
        }
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($payload !== null) {
            $_args['payload'] = $payload;
        }

        return Hydrator::object($this->mp->toncenter->performApiRequest(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Toncenter\ApiResponse::class);
    }

    /**
     * toncenter.getStreamingUrl parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/toncenter.getStreamingUrl.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Toncenter\StreamingUrl
     */
    public function getStreamingUrl(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Toncenter\StreamingUrl
    {
        $_args = [];

        return Hydrator::object($this->mp->toncenter->getStreamingUrl(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Toncenter\StreamingUrl::class);
    }
}
