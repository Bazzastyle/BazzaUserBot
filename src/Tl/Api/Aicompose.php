<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "aicompose" (layer 234), tipizzati. Wrapper di $api->aicompose->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Aicompose
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * aicompose.createTone parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.createTone.html
     *
     * @param bool|null $display_author
     * @param int|null $emoji_id
     * @param string|null $title
     * @param string|null $prompt
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\AiComposeTone
     */
    public function createTone(
        bool|null $display_author = null,
        int|null $emoji_id = null,
        string|null $title = null,
        string|null $prompt = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone
    {
        $_args = [];
        if ($display_author !== null) {
            $_args['display_author'] = $display_author;
        }
        if ($emoji_id !== null) {
            $_args['emoji_id'] = $emoji_id;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($prompt !== null) {
            $_args['prompt'] = $prompt;
        }

        return Hydrator::object($this->mp->aicompose->createTone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone::class);
    }

    /**
     * aicompose.updateTone parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.updateTone.html
     *
     * @param Type\InputAiComposeTone|array $tone
     * @param bool|null $display_author
     * @param int|null $emoji_id
     * @param string|null $title
     * @param string|null $prompt
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\AiComposeTone
     */
    public function updateTone(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array $tone,
        bool|null $display_author = null,
        int|null $emoji_id = null,
        string|null $title = null,
        string|null $prompt = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone
    {
        $_args = ['tone' => $tone];
        if ($display_author !== null) {
            $_args['display_author'] = $display_author;
        }
        if ($emoji_id !== null) {
            $_args['emoji_id'] = $emoji_id;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($prompt !== null) {
            $_args['prompt'] = $prompt;
        }

        return Hydrator::object($this->mp->aicompose->updateTone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeTone::class);
    }

    /**
     * aicompose.saveTone parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.saveTone.html
     *
     * @param Type\InputAiComposeTone|array $tone
     * @param bool|null $unsave
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveTone(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array $tone,
        bool|null $unsave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['tone' => $tone];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return (bool) $this->mp->aicompose->saveTone(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * aicompose.deleteTone parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.deleteTone.html
     *
     * @param Type\InputAiComposeTone|array $tone
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteTone(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array $tone,
        array $_extra = [],
    ): bool
    {
        $_args = ['tone' => $tone];

        return (bool) $this->mp->aicompose->deleteTone(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * aicompose.getTone parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.getTone.html
     *
     * @param Type\InputAiComposeTone|array $tone
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Aicompose\Tones
     */
    public function getTone(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array $tone,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Aicompose\Tones
    {
        $_args = ['tone' => $tone];

        return Hydrator::object($this->mp->aicompose->getTone(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Aicompose\Tones::class);
    }

    /**
     * aicompose.getTones parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.getTones.html
     *
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Aicompose\Tones
     */
    public function getTones(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Aicompose\Tones
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->aicompose->getTones(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Aicompose\Tones::class);
    }

    /**
     * aicompose.getToneExample parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.getToneExample.html
     *
     * @param Type\InputAiComposeTone|array $tone
     * @param int|null $num
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\AiComposeToneExample
     */
    public function getToneExample(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeTone|array $tone,
        int|null $num = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeToneExample
    {
        $_args = ['tone' => $tone];
        if ($num !== null) {
            $_args['num'] = $num;
        }

        return Hydrator::object($this->mp->aicompose->getToneExample(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\AiComposeToneExample::class);
    }

    /**
     * aicompose.setChatStyle parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/aicompose.setChatStyle.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\InputAiComposeStyle|array|null $style
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setChatStyle(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeStyle|array|null $style = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($style !== null) {
            $_args['style'] = $style;
        }

        return (bool) $this->mp->aicompose->setChatStyle(...Hydrator::toWire($_args + $_extra));
    }
}
