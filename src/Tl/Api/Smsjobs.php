<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "smsjobs" (layer 234), tipizzati. Wrapper di $api->smsjobs->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Smsjobs
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Check if we can process SMS jobs (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.isEligibleToJoin.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Smsjobs\EligibilityToJoin
     */
    public function isEligibleToJoin(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Smsjobs\EligibilityToJoin
    {
        $_args = [];

        return Hydrator::object($this->mp->smsjobs->isEligibleToJoin(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Smsjobs\EligibilityToJoin::class);
    }

    /**
     * Enable SMS jobs (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.join.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function join(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->smsjobs->join(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Disable SMS jobs (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.leave.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function leave(
        array $_extra = [],
    ): bool
    {
        $_args = [];

        return (bool) $this->mp->smsjobs->leave(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Update SMS job settings (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.updateSettings.html
     *
     * @param bool|null $allow_international Allow international numbers?
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateSettings(
        bool|null $allow_international = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($allow_international !== null) {
            $_args['allow_international'] = $allow_international;
        }

        return (bool) $this->mp->smsjobs->updateSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get SMS jobs status (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.getStatus.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Smsjobs\Status
     */
    public function getStatus(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Smsjobs\Status
    {
        $_args = [];

        return Hydrator::object($this->mp->smsjobs->getStatus(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Smsjobs\Status::class);
    }

    /**
     * Get info about an SMS job (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.getSmsJob.html
     *
     * @param string|null $job_id Job ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\SmsJob
     */
    public function getSmsJob(
        string|null $job_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\SmsJob
    {
        $_args = [];
        if ($job_id !== null) {
            $_args['job_id'] = $job_id;
        }

        return Hydrator::object($this->mp->smsjobs->getSmsJob(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\SmsJob::class);
    }

    /**
     * Finish an SMS job (official clients only).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/smsjobs.finishJob.html
     *
     * @param string|null $job_id Job ID.
     * @param string|null $error If failed, the error.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function finishJob(
        string|null $job_id = null,
        string|null $error = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($job_id !== null) {
            $_args['job_id'] = $job_id;
        }
        if ($error !== null) {
            $_args['error'] = $error;
        }

        return (bool) $this->mp->smsjobs->finishJob(...Hydrator::toWire($_args + $_extra));
    }
}
