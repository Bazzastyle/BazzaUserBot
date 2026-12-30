<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "ephemeral" (layer 239), tipizzati. Wrapper di $api->ephemeral->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Ephemeral
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * ephemeral.sendMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.sendMessage.html
     *
     * @param Type\InputUser|int|string|array|object $receiver_id
     * @param bool|null $invert_media
     * @param bool|null $welcome
     * @param bool|null $anchor
     * @param bool|null $noforwards
     * @param bool|null $transcribed
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param int|null $query_id
     * @param string|null $message
     * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
     * @param list<Type\MessageEntity>|null $entities
     * @param Type\InputMedia|array|object|null $media
     * @param Type\ReplyMarkup|array|null $reply_markup
     * @param Type\InputRichMessage|array|null $rich_message
     * @param Type\InputReplyTo|array|null $reply_to
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendMessage(
        int|string|array|object $receiver_id,
        bool|null $invert_media = null,
        bool|null $welcome = null,
        bool|null $anchor = null,
        bool|null $noforwards = null,
        bool|null $transcribed = null,
        int|string|array|object|null $peer = null,
        int|null $query_id = null,
        string|null $message = null,
        array|null $transcription_timestamps = null,
        array|null $entities = null,
        array|object|null $media = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup|array|null $reply_markup = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $rich_message = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo|array|null $reply_to = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['receiver_id' => $receiver_id];
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($welcome !== null) {
            $_args['welcome'] = $welcome;
        }
        if ($anchor !== null) {
            $_args['anchor'] = $anchor;
        }
        if ($noforwards !== null) {
            $_args['noforwards'] = $noforwards;
        }
        if ($transcribed !== null) {
            $_args['transcribed'] = $transcribed;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($transcription_timestamps !== null) {
            $_args['transcription_timestamps'] = $transcription_timestamps;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($reply_markup !== null) {
            $_args['reply_markup'] = $reply_markup;
        }
        if ($rich_message !== null) {
            $_args['rich_message'] = $rich_message;
        }
        if ($reply_to !== null) {
            $_args['reply_to'] = $reply_to;
        }

        return Hydrator::object($this->mp->ephemeral->sendMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * ephemeral.deleteMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.deleteMessage.html
     *
     * @param Type\InputUser|int|string|array|object $receiver_id
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param int|null $id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteMessage(
        int|string|array|object $receiver_id,
        int|string|array|object|null $peer = null,
        int|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['receiver_id' => $receiver_id];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->ephemeral->deleteMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * ephemeral.reportMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.reportMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $id
     * @param string|null $option
     * @param string|null $message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\ReportResult
     */
    public function reportMessage(
        int|string|array|object $peer,
        int|null $id = null,
        string|null $option = null,
        string|null $message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($option !== null) {
            $_args['option'] = $option;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return Hydrator::object($this->mp->ephemeral->reportMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult::class);
    }

    /**
     * ephemeral.getCallbackAnswer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.getCallbackAnswer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $id
     * @param string|null $data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotCallbackAnswer
     */
    public function getCallbackAnswer(
        int|string|array|object $peer,
        int|null $id = null,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotCallbackAnswer
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->ephemeral->getCallbackAnswer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotCallbackAnswer::class);
    }

    /**
     * ephemeral.editMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.editMessage.html
     *
     * @param Type\InputUser|int|string|array|object $receiver_id
     * @param bool|null $invert_media
     * @param bool|null $welcome
     * @param bool|null $transcribed
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param int|null $id
     * @param string|null $message
     * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
     * @param Type\InputMedia|array|object|null $media
     * @param list<Type\MessageEntity>|null $entities
     * @param Type\ReplyMarkup|array|null $reply_markup
     * @param Type\InputRichMessage|array|null $rich_message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function editMessage(
        int|string|array|object $receiver_id,
        bool|null $invert_media = null,
        bool|null $welcome = null,
        bool|null $transcribed = null,
        int|string|array|object|null $peer = null,
        int|null $id = null,
        string|null $message = null,
        array|null $transcription_timestamps = null,
        array|object|null $media = null,
        array|null $entities = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup|array|null $reply_markup = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage|array|null $rich_message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['receiver_id' => $receiver_id];
        if ($invert_media !== null) {
            $_args['invert_media'] = $invert_media;
        }
        if ($welcome !== null) {
            $_args['welcome'] = $welcome;
        }
        if ($transcribed !== null) {
            $_args['transcribed'] = $transcribed;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }
        if ($transcription_timestamps !== null) {
            $_args['transcription_timestamps'] = $transcription_timestamps;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }
        if ($entities !== null) {
            $_args['entities'] = $entities;
        }
        if ($reply_markup !== null) {
            $_args['reply_markup'] = $reply_markup;
        }
        if ($rich_message !== null) {
            $_args['rich_message'] = $rich_message;
        }

        return Hydrator::object($this->mp->ephemeral->editMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * ephemeral.deleteWelcomeMessage parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.deleteWelcomeMessage.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteWelcomeMessage(
        int|string|array|object $peer,
        int|null $id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (bool) $this->mp->ephemeral->deleteWelcomeMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * ephemeral.deleteAllWelcomeMessages parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.deleteAllWelcomeMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteAllWelcomeMessages(
        int|string|array|object $peer,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];

        return (bool) $this->mp->ephemeral->deleteAllWelcomeMessages(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * ephemeral.getWelcomeMessages parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/ephemeral.getWelcomeMessages.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Ephemeral\WelcomeMessages
     */
    public function getWelcomeMessages(
        int|string|array|object $peer,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Ephemeral\WelcomeMessages
    {
        $_args = ['peer' => $peer];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->ephemeral->getWelcomeMessages(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Ephemeral\WelcomeMessages::class);
    }
}
