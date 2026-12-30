<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "agent" (layer 239), tipizzati. Wrapper di $api->agent->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Agent
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * agent.getProviders parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.getProviders.html
     *
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Providers
     */
    public function getProviders(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Providers
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->agent->getProviders(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Providers::class);
    }

    /**
     * agent.getSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.getSettings.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Settings
     */
    public function getSettings(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
    {
        $_args = [];

        return Hydrator::object($this->mp->agent->getSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings::class);
    }

    /**
     * agent.getModels parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.getModels.html
     *
     * @param string|null $provider
     * @param string|null $query
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Models
     */
    public function getModels(
        string|null $provider = null,
        string|null $query = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Models
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->agent->getModels(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Models::class);
    }

    /**
     * agent.setModel parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.setModel.html
     *
     * @param string|null $model
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Settings
     */
    public function setModel(
        string|null $model = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
    {
        $_args = [];
        if ($model !== null) {
            $_args['model'] = $model;
        }

        return Hydrator::object($this->mp->agent->setModel(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings::class);
    }

    /**
     * agent.setEffort parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.setEffort.html
     *
     * @param string|null $effort
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Settings
     */
    public function setEffort(
        string|null $effort = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
    {
        $_args = [];
        if ($effort !== null) {
            $_args['effort'] = $effort;
        }

        return Hydrator::object($this->mp->agent->setEffort(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings::class);
    }

    /**
     * agent.connect parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.connect.html
     *
     * @param string|null $provider
     * @param string|null $key
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Settings
     */
    public function connect(
        string|null $provider = null,
        string|null $key = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($key !== null) {
            $_args['key'] = $key;
        }

        return Hydrator::object($this->mp->agent->connect(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings::class);
    }

    /**
     * agent.disconnect parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.disconnect.html
     *
     * @param string|null $provider
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Settings
     */
    public function disconnect(
        string|null $provider = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }

        return Hydrator::object($this->mp->agent->disconnect(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings::class);
    }

    /**
     * agent.setActiveProvider parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/agent.setActiveProvider.html
     *
     * @param string|null $provider
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Agent\Settings
     */
    public function setActiveProvider(
        string|null $provider = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }

        return Hydrator::object($this->mp->agent->setActiveProvider(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Settings::class);
    }
}
