<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "bots" (layer 239), tipizzati. Wrapper di $api->bots->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Bots
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Sends a custom request; for bots only
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.sendCustomRequest.html
     *
     * @param Type\DataJSON|array $params JSON-serialized method parameters
     * @param string|null $custom_method The method name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\DataJSON
     */
    public function sendCustomRequest(
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $params,
        string|null $custom_method = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON
    {
        $_args = ['params' => $params];
        if ($custom_method !== null) {
            $_args['custom_method'] = $custom_method;
        }

        return Hydrator::object($this->mp->bots->sendCustomRequest(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class);
    }

    /**
     * Answers a custom query; for bots only
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.answerWebhookJSONQuery.html
     *
     * @param Type\DataJSON|array $data JSON-serialized answer to the query
     * @param int|null $query_id Identifier of a custom query
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function answerWebhookJSONQuery(
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $data,
        int|null $query_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['data' => $data];
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }

        return (bool) $this->mp->bots->answerWebhookJSONQuery(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Set bot command list
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setBotCommands.html
     *
     * @param Type\BotCommandScope|array $scope Command scope
     * @param string|null $lang_code Language code
     * @param list<Type\BotCommand>|null $commands Bot commands
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotCommands(
        \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope|array $scope,
        string|null $lang_code = null,
        array|null $commands = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['scope' => $scope];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($commands !== null) {
            $_args['commands'] = $commands;
        }

        return (bool) $this->mp->bots->setBotCommands(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Clear bot commands for the specified bot scope and language code
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.resetBotCommands.html
     *
     * @param Type\BotCommandScope|array $scope Command scope
     * @param string|null $lang_code Language code
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function resetBotCommands(
        \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope|array $scope,
        string|null $lang_code = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['scope' => $scope];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return (bool) $this->mp->bots->resetBotCommands(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Obtain a list of bot commands for the specified bot scope and language code
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getBotCommands.html
     *
     * @param Type\BotCommandScope|array $scope Command scope
     * @param string|null $lang_code Language code
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\BotCommand>
     */
    public function getBotCommands(
        \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope|array $scope,
        string|null $lang_code = null,
        array $_extra = [],
    ): array
    {
        $_args = ['scope' => $scope];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::list($this->mp->bots->getBotCommands(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BotCommand::class);
    }

    /**
     * Sets the [menu button action »](https://core.telegram.org/api/bots/menu) for a given user or
     *     for all users
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setBotMenuButton.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID
     * @param Type\BotMenuButton|array $button Bot menu button action
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotMenuButton(
        int|string|array|object $user_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton|array $button,
        array $_extra = [],
    ): bool
    {
        $_args = ['user_id' => $user_id, 'button' => $button];

        return (bool) $this->mp->bots->setBotMenuButton(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Gets the menu button action for a given user or for all users, previously set using
     *     [bots.setBotMenuButton](https://docs.madelineproto.xyz/API_docs/methods/bots.setBotMenuButton.html);
     *     users can see this information in the
     *     [botInfo](https://docs.madelineproto.xyz/API_docs/constructors/botInfo.html) constructor.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getBotMenuButton.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID or empty for the default menu
     *     button.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\BotMenuButton
     */
    public function getBotMenuButton(
        int|string|array|object $user_id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton
    {
        $_args = ['user_id' => $user_id];

        return Hydrator::object($this->mp->bots->getBotMenuButton(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton::class);
    }

    /**
     * Set the default [suggested admin
     *     rights](https://core.telegram.org/api/rights#suggested-bot-rights) for bots being added as
     *     admins to channels, see [here for more info on how to handle them
     *     »](https://core.telegram.org/api/rights#suggested-bot-rights).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setBotBroadcastDefaultAdminRights.html
     *
     * @param Type\ChatAdminRights|array $admin_rights Admin rights
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotBroadcastDefaultAdminRights(
        \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights|array $admin_rights,
        array $_extra = [],
    ): bool
    {
        $_args = ['admin_rights' => $admin_rights];

        return (bool) $this->mp->bots->setBotBroadcastDefaultAdminRights(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Set the default [suggested admin
     *     rights](https://core.telegram.org/api/rights#suggested-bot-rights) for bots being added as
     *     admins to groups, see [here for more info on how to handle them
     *     »](https://core.telegram.org/api/rights#suggested-bot-rights).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setBotGroupDefaultAdminRights.html
     *
     * @param Type\ChatAdminRights|array $admin_rights Admin rights
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotGroupDefaultAdminRights(
        \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights|array $admin_rights,
        array $_extra = [],
    ): bool
    {
        $_args = ['admin_rights' => $admin_rights];

        return (bool) $this->mp->bots->setBotGroupDefaultAdminRights(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Set localized name, about text and description of a bot (or of the current account, if called
     *     by a bot).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setBotInfo.html
     *
     * @param Type\InputUser|int|string|array|object|null $bot If called by a user, **must** contain the
     *     peer of a bot we own.
     * @param string|null $lang_code Language code, if left empty update the fallback about text and
     *     description
     * @param string|null $name New bot name
     * @param string|null $about New about text
     * @param string|null $description New description
     * @param Type\InputPhoto|array|object|null $description_photo
     * @param Type\InputDocument|array|object|null $description_document
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setBotInfo(
        int|string|array|object|null $bot = null,
        string|null $lang_code = null,
        string|null $name = null,
        string|null $about = null,
        string|null $description = null,
        array|object|null $description_photo = null,
        array|object|null $description_document = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($bot !== null) {
            $_args['bot'] = $bot;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($name !== null) {
            $_args['name'] = $name;
        }
        if ($about !== null) {
            $_args['about'] = $about;
        }
        if ($description !== null) {
            $_args['description'] = $description;
        }
        if ($description_photo !== null) {
            $_args['description_photo'] = $description_photo;
        }
        if ($description_document !== null) {
            $_args['description_document'] = $description_document;
        }

        return (bool) $this->mp->bots->setBotInfo(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get localized name, about text and description of a bot (or of the current account, if called
     *     by a bot).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getBotInfo.html
     *
     * @param Type\InputUser|int|string|array|object|null $bot If called by a user, **must** contain the
     *     peer of a bot we own.
     * @param string|null $lang_code Language code, if left empty this method will return the fallback
     *     about text and description.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Bots\BotInfo
     */
    public function getBotInfo(
        int|string|array|object|null $bot = null,
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Bots\BotInfo
    {
        $_args = [];
        if ($bot !== null) {
            $_args['bot'] = $bot;
        }
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->bots->getBotInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Bots\BotInfo::class);
    }

    /**
     * Reorder usernames associated to a bot we own.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.reorderUsernames.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param list<string>|null $order The new order for active usernames. All active usernames must be
     *     specified.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderUsernames(
        int|string|array|object $bot,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->bots->reorderUsernames(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Activate or deactivate a purchased [fragment.com](https://fragment.com) username associated
     *     to a bot we own.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.toggleUsername.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param string|null $username Username
     * @param bool|null $active Whether to activate or deactivate it
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleUsername(
        int|string|array|object $bot,
        string|null $username = null,
        bool|null $active = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($username !== null) {
            $_args['username'] = $username;
        }
        if ($active !== null) {
            $_args['active'] = $active;
        }

        return (bool) $this->mp->bots->toggleUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Check whether the specified bot can send us messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.canSendMessage.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function canSendMessage(
        int|string|array|object $bot,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];

        return (bool) $this->mp->bots->canSendMessage(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Allow the specified bot to send us messages
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.allowSendMessage.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function allowSendMessage(
        int|string|array|object $bot,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['bot' => $bot];

        return Hydrator::object($this->mp->bots->allowSendMessage(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Send a custom request from a [mini bot app](https://core.telegram.org/api/bots/webapps),
     *     triggered by a [web_app_invoke_custom_method event
     *     »](https://core.telegram.org/api/web-events#web-app-invoke-custom-method).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.invokeWebViewCustomMethod.html
     *
     * @param Type\InputUser|int|string|array|object $bot Identifier of the bot associated to the [mini
     *     bot
     *     app](https://core.telegram.org/api/bots/webapps)
     * @param Type\DataJSON|array $params Method parameters
     * @param string|null $custom_method Identifier of the custom method to invoke
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\DataJSON
     */
    public function invokeWebViewCustomMethod(
        int|string|array|object $bot,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $params,
        string|null $custom_method = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON
    {
        $_args = ['bot' => $bot, 'params' => $params];
        if ($custom_method !== null) {
            $_args['custom_method'] = $custom_method;
        }

        return Hydrator::object($this->mp->bots->invokeWebViewCustomMethod(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class);
    }

    /**
     * Fetch popular [Main Mini Apps](https://core.telegram.org/api/bots/webapps#main-mini-apps), to
     *     be used in the [apps tab of global search »](https://core.telegram.org/api/search#apps-tab).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getPopularAppBots.html
     *
     * @param string|null $offset Offset for [pagination](https://core.telegram.org/api/offsets),
     *     initially an empty string, then re-use the `next_offset` returned by
     *     the previous query.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Bots\PopularAppBots
     */
    public function getPopularAppBots(
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Bots\PopularAppBots
    {
        $_args = [];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->bots->getPopularAppBots(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Bots\PopularAppBots::class);
    }

    /**
     * Add a [main mini app preview, see here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.addPreviewMedia.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the Main Mini App.
     * @param Type\InputMedia|array|object $media The photo/video preview, uploaded using
     *     [messages.uploadMedia](https://docs.madelineproto.xyz/API_docs/methods/messages.uploadMedia.html).
     * @param string|null $lang_code ISO 639-1 language code, indicating the localization of the preview
     *     to add.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\BotPreviewMedia
     */
    public function addPreviewMedia(
        int|string|array|object $bot,
        array|object $media,
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia
    {
        $_args = ['bot' => $bot, 'media' => $media];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->bots->addPreviewMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia::class);
    }

    /**
     * Edit a [main mini app preview, see here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.editPreviewMedia.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the Main Mini App.
     * @param Type\InputMedia|array|object $media The photo/video preview to replace, previously fetched
     *     as specified [here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews).
     * @param Type\InputMedia|array|object $new_media The new photo/video preview, uploaded using
     *     [messages.uploadMedia](https://docs.madelineproto.xyz/API_docs/methods/messages.uploadMedia.html).
     * @param string|null $lang_code ISO 639-1 language code, indicating the localization of the preview
     *     to edit.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\BotPreviewMedia
     */
    public function editPreviewMedia(
        int|string|array|object $bot,
        array|object $media,
        array|object $new_media,
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia
    {
        $_args = ['bot' => $bot, 'media' => $media, 'new_media' => $new_media];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->bots->editPreviewMedia(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia::class);
    }

    /**
     * Delete a [main mini app preview, see here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.deletePreviewMedia.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the Main Mini App.
     * @param string|null $lang_code ISO 639-1 language code, indicating the localization of the preview
     *     to delete.
     * @param list<Type\InputMedia>|null $media The photo/video preview to delete, previously fetched as
     *     specified [here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deletePreviewMedia(
        int|string|array|object $bot,
        string|null $lang_code = null,
        array|null $media = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($media !== null) {
            $_args['media'] = $media;
        }

        return (bool) $this->mp->bots->deletePreviewMedia(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Reorder a [main mini app previews, see here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.reorderPreviewMedias.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the Main Mini App.
     * @param string|null $lang_code ISO 639-1 language code, indicating the localization of the
     *     previews to reorder.
     * @param list<Type\InputMedia>|null $order New order of the previews.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderPreviewMedias(
        int|string|array|object $bot,
        string|null $lang_code = null,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->bots->reorderPreviewMedias(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Bot owners only, fetch [main mini app preview information, see here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getPreviewInfo.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the Main Mini App.
     * @param string|null $lang_code Fetch previews for the specified ISO 639-1 language code.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Bots\PreviewInfo
     */
    public function getPreviewInfo(
        int|string|array|object $bot,
        string|null $lang_code = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Bots\PreviewInfo
    {
        $_args = ['bot' => $bot];
        if ($lang_code !== null) {
            $_args['lang_code'] = $lang_code;
        }

        return Hydrator::object($this->mp->bots->getPreviewInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Bots\PreviewInfo::class);
    }

    /**
     * Fetch [main mini app previews, see here
     *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getPreviewMedias.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the Main Mini App.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\BotPreviewMedia>
     */
    public function getPreviewMedias(
        int|string|array|object $bot,
        array $_extra = [],
    ): array
    {
        $_args = ['bot' => $bot];

        return Hydrator::list($this->mp->bots->getPreviewMedias(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia::class);
    }

    /**
     * Change the emoji status of a user (invoked by bots, see [here
     *     »](https://core.telegram.org/api/emoji-status#setting-an-emoji-status-from-a-bot) for more
     *     info on the full flow)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.updateUserEmojiStatus.html
     *
     * @param Type\InputUser|int|string|array|object $user_id The user whose emoji status should be
     *     changed
     * @param Type\EmojiStatus|array $emoji_status The emoji status
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function updateUserEmojiStatus(
        int|string|array|object $user_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus|array $emoji_status,
        array $_extra = [],
    ): bool
    {
        $_args = ['user_id' => $user_id, 'emoji_status' => $emoji_status];

        return (bool) $this->mp->bots->updateUserEmojiStatus(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Allow or prevent a bot from [changing our emoji status
     *     »](https://core.telegram.org/api/emoji-status#setting-an-emoji-status-from-a-bot)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.toggleUserEmojiStatusPermission.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param bool|null $enabled Whether to allow or prevent the bot from changing our emoji status
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleUserEmojiStatusPermission(
        int|string|array|object $bot,
        bool|null $enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return (bool) $this->mp->bots->toggleUserEmojiStatusPermission(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Check if a [mini app](https://core.telegram.org/api/bots/webapps) can request the download of
     *     a specific file: called when handling [web_app_request_file_download events
     *     »](https://core.telegram.org/api/web-events#web-app-request-file-download)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.checkDownloadFileParams.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot that owns the [mini
     *     app](https://core.telegram.org/api/bots/webapps)
     *     that requested the download
     * @param string|null $file_name The `filename` from the [web_app_request_file_download event
     *     »](https://core.telegram.org/api/web-events#web-app-request-file-download)
     * @param string|null $url The `url` from the [web_app_request_file_download event
     *     »](https://core.telegram.org/api/web-events#web-app-request-file-download)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkDownloadFileParams(
        int|string|array|object $bot,
        string|null $file_name = null,
        string|null $url = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($file_name !== null) {
            $_args['file_name'] = $file_name;
        }
        if ($url !== null) {
            $_args['url'] = $url;
        }

        return (bool) $this->mp->bots->checkDownloadFileParams(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get a list of bots owned by the current user
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getAdminedBots.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\User>
     */
    public function getAdminedBots(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->bots->getAdminedBots(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * Create, edit or delete the [affiliate program](https://core.telegram.org/api/bots/referrals)
     *     of a bot we own
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.updateStarRefProgram.html
     *
     * @param Type\InputUser|int|string|array|object $bot The bot
     * @param int|null $commission_permille The permille commission rate: it indicates the share of
     *     Telegram Stars received by affiliates for every transaction
     *     made by users they referred inside of the bot. The minimum
     *     and maximum values for this parameter are contained in the
     *     [starref_min_commission_permille](https://core.telegram.org/api/config#starref-min-commission-permille)
     *     and
     *     [starref_max_commission_permille](https://core.telegram.org/api/config#starref-max-commission-permille)
     *     client configuration parameters. Can be `0` to terminate the
     *     affiliate program. Both the duration and the commission may
     *     only be raised after creation of the program: to lower them,
     *     the program must first be terminated and a new one created.
     * @param int|null $duration_months Indicates the duration of the affiliate program; if not set,
     *     there is no expiration date.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\StarRefProgram
     */
    public function updateStarRefProgram(
        int|string|array|object $bot,
        int|null $commission_permille = null,
        int|null $duration_months = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\StarRefProgram
    {
        $_args = ['bot' => $bot];
        if ($commission_permille !== null) {
            $_args['commission_permille'] = $commission_permille;
        }
        if ($duration_months !== null) {
            $_args['duration_months'] = $duration_months;
        }

        return Hydrator::object($this->mp->bots->updateStarRefProgram(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StarRefProgram::class);
    }

    /**
     * Verify a user or chat [on behalf of an organization
     *     »](https://core.telegram.org/api/bots/verification).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setCustomVerification.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer to verify
     * @param bool|null $enabled If set, adds the verification; otherwise removes verification.
     * @param Type\InputUser|int|string|array|object|null $bot Must **not** be set if invoked by a bot,
     *     **must** be set to the ID of an owned bot
     *     if invoked by a user.
     * @param Type\TextWithEntities|array|null $custom_description
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setCustomVerification(
        int|string|array|object $peer,
        bool|null $enabled = null,
        int|string|array|object|null $bot = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array|null $custom_description = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }
        if ($bot !== null) {
            $_args['bot'] = $bot;
        }
        if ($custom_description !== null) {
            $_args['custom_description'] = $custom_description;
        }

        return (bool) $this->mp->bots->setCustomVerification(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Obtain a list of similarly themed bots, selected based on similarities in their subscriber
     *     bases, see [here »](https://core.telegram.org/api/recommend) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getBotRecommendations.html
     *
     * @param Type\InputUser|int|string|array|object $bot The method will return bots related to the
     *     passed bot.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Users\Users
     */
    public function getBotRecommendations(
        int|string|array|object $bot,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Users\Users
    {
        $_args = ['bot' => $bot];

        return Hydrator::object($this->mp->bots->getBotRecommendations(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Users\Users::class);
    }

    /**
     * bots.checkUsername parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.checkUsername.html
     *
     * @param bool|null $additional
     * @param string|null $username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkUsername(
        bool|null $additional = null,
        string|null $username = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($additional !== null) {
            $_args['additional'] = $additional;
        }
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return (bool) $this->mp->bots->checkUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.createBot parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.createBot.html
     *
     * @param Type\InputUser|int|string|array|object $manager_id
     * @param bool|null $via_deeplink
     * @param string|null $name
     * @param string|null $username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function createBot(
        int|string|array|object $manager_id,
        bool|null $via_deeplink = null,
        string|null $name = null,
        string|null $username = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = ['manager_id' => $manager_id];
        if ($via_deeplink !== null) {
            $_args['via_deeplink'] = $via_deeplink;
        }
        if ($name !== null) {
            $_args['name'] = $name;
        }
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return Hydrator::object($this->mp->bots->createBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * bots.exportBotToken parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.exportBotToken.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param bool|null $revoke
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Bots\ExportedBotToken
     */
    public function exportBotToken(
        int|string|array|object $bot,
        bool|null $revoke = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Bots\ExportedBotToken
    {
        $_args = ['bot' => $bot];
        if ($revoke !== null) {
            $_args['revoke'] = $revoke;
        }

        return Hydrator::object($this->mp->bots->exportBotToken(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Bots\ExportedBotToken::class);
    }

    /**
     * bots.requestWebViewButton parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.requestWebViewButton.html
     *
     * @param Type\InputUser|int|string|array|object $user_id
     * @param Type\KeyboardButton|array $button
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Bots\RequestedButton
     */
    public function requestWebViewButton(
        int|string|array|object $user_id,
        \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButton|array $button,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Bots\RequestedButton
    {
        $_args = ['user_id' => $user_id, 'button' => $button];

        return Hydrator::object($this->mp->bots->requestWebViewButton(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Bots\RequestedButton::class);
    }

    /**
     * bots.getRequestedWebViewButton parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getRequestedWebViewButton.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param string|null $webapp_req_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\KeyboardButton
     */
    public function getRequestedWebViewButton(
        int|string|array|object $bot,
        string|null $webapp_req_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButton
    {
        $_args = ['bot' => $bot];
        if ($webapp_req_id !== null) {
            $_args['webapp_req_id'] = $webapp_req_id;
        }

        return Hydrator::object($this->mp->bots->getRequestedWebViewButton(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardButton::class);
    }

    /**
     * bots.getAccessSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getAccessSettings.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Bots\AccessSettings
     */
    public function getAccessSettings(
        int|string|array|object $bot,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Bots\AccessSettings
    {
        $_args = ['bot' => $bot];

        return Hydrator::object($this->mp->bots->getAccessSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Bots\AccessSettings::class);
    }

    /**
     * bots.editAccessSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.editAccessSettings.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param bool|null $restricted
     * @param list<Type\InputUser>|null $add_users
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editAccessSettings(
        int|string|array|object $bot,
        bool|null $restricted = null,
        array|null $add_users = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($restricted !== null) {
            $_args['restricted'] = $restricted;
        }
        if ($add_users !== null) {
            $_args['add_users'] = $add_users;
        }

        return (bool) $this->mp->bots->editAccessSettings(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.setJoinChatResults parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setJoinChatResults.html
     *
     * @param Type\JoinChatBotResult|array $result
     * @param int|null $query_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function setJoinChatResults(
        \Bazzastyle\BazzaUserBot\Tl\Type\JoinChatBotResult|array $result,
        int|null $query_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['result' => $result];
        if ($query_id !== null) {
            $_args['query_id'] = $query_id;
        }

        return (bool) $this->mp->bots->setJoinChatResults(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.addUsername parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.addUsername.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param string|null $username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function addUsername(
        int|string|array|object $bot,
        string|null $username = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return (bool) $this->mp->bots->addUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.removeUsername parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.removeUsername.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param string|null $username
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function removeUsername(
        int|string|array|object $bot,
        string|null $username = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['bot' => $bot];
        if ($username !== null) {
            $_args['username'] = $username;
        }

        return (bool) $this->mp->bots->removeUsername(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.setBotSettings parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.setBotSettings.html
     *
     * @param Type\InputUser|int|string|array|object|null $bot
     * @param bool|null $inline_mode
     * @param string|null $inline_placeholder
     * @param bool|null $inline_geo
     * @param int|null $inline_feedback
     * @param bool|null $nochats
     * @param bool|null $chat_history
     * @param bool|null $business
     * @param bool|null $can_manage_bots
     * @param bool|null $guestchat
     * @param bool|null $guard
     * @param bool|null $forum_view
     * @param bool|null $forum_can_manage_topics
     * @param bool|null $forum_sidebar
     * @param bool|null $bot_to_bot_communication_mode
     * @param string|null $callback_mode
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\User
     */
    public function setBotSettings(
        int|string|array|object|null $bot = null,
        bool|null $inline_mode = null,
        string|null $inline_placeholder = null,
        bool|null $inline_geo = null,
        int|null $inline_feedback = null,
        bool|null $nochats = null,
        bool|null $chat_history = null,
        bool|null $business = null,
        bool|null $can_manage_bots = null,
        bool|null $guestchat = null,
        bool|null $guard = null,
        bool|null $forum_view = null,
        bool|null $forum_can_manage_topics = null,
        bool|null $forum_sidebar = null,
        bool|null $bot_to_bot_communication_mode = null,
        string|null $callback_mode = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\User
    {
        $_args = [];
        if ($bot !== null) {
            $_args['bot'] = $bot;
        }
        if ($inline_mode !== null) {
            $_args['inline_mode'] = $inline_mode;
        }
        if ($inline_placeholder !== null) {
            $_args['inline_placeholder'] = $inline_placeholder;
        }
        if ($inline_geo !== null) {
            $_args['inline_geo'] = $inline_geo;
        }
        if ($inline_feedback !== null) {
            $_args['inline_feedback'] = $inline_feedback;
        }
        if ($nochats !== null) {
            $_args['nochats'] = $nochats;
        }
        if ($chat_history !== null) {
            $_args['chat_history'] = $chat_history;
        }
        if ($business !== null) {
            $_args['business'] = $business;
        }
        if ($can_manage_bots !== null) {
            $_args['can_manage_bots'] = $can_manage_bots;
        }
        if ($guestchat !== null) {
            $_args['guestchat'] = $guestchat;
        }
        if ($guard !== null) {
            $_args['guard'] = $guard;
        }
        if ($forum_view !== null) {
            $_args['forum_view'] = $forum_view;
        }
        if ($forum_can_manage_topics !== null) {
            $_args['forum_can_manage_topics'] = $forum_can_manage_topics;
        }
        if ($forum_sidebar !== null) {
            $_args['forum_sidebar'] = $forum_sidebar;
        }
        if ($bot_to_bot_communication_mode !== null) {
            $_args['bot_to_bot_communication_mode'] = $bot_to_bot_communication_mode;
        }
        if ($callback_mode !== null) {
            $_args['callback_mode'] = $callback_mode;
        }

        return Hydrator::object($this->mp->bots->setBotSettings(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\User::class);
    }

    /**
     * bots.getProfileWidgetQueryAnswer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getProfileWidgetQueryAnswer.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param Type\WidgetQueryType|array $query_type
     * @param string|null $data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\BotWidgetQueryAnswer
     */
    public function getProfileWidgetQueryAnswer(
        int|string|array|object $bot,
        \Bazzastyle\BazzaUserBot\Tl\Type\WidgetQueryType|array $query_type,
        string|null $data = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotWidgetQueryAnswer
    {
        $_args = ['bot' => $bot, 'query_type' => $query_type];
        if ($data !== null) {
            $_args['data'] = $data;
        }

        return Hydrator::object($this->mp->bots->getProfileWidgetQueryAnswer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotWidgetQueryAnswer::class);
    }

    /**
     * bots.editProfileWidgetData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.editProfileWidgetData.html
     *
     * @param int|null $cache_time
     * @param string|null $public_data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editProfileWidgetData(
        int|null $cache_time = null,
        string|null $public_data = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($cache_time !== null) {
            $_args['cache_time'] = $cache_time;
        }
        if ($public_data !== null) {
            $_args['public_data'] = $public_data;
        }

        return (bool) $this->mp->bots->editProfileWidgetData(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.editProfileWidgetChatData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.editProfileWidgetChatData.html
     *
     * @param Type\InputUser|int|string|array|object $user_id
     * @param string|null $chat_data
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function editProfileWidgetChatData(
        int|string|array|object $user_id,
        string|null $chat_data = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['user_id' => $user_id];
        if ($chat_data !== null) {
            $_args['chat_data'] = $chat_data;
        }

        return (bool) $this->mp->bots->editProfileWidgetChatData(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * bots.getProfileWidgetPublicData parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/bots.getProfileWidgetPublicData.html
     *
     * @param Type\InputUser|int|string|array|object $bot
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\WidgetPublicData
     */
    public function getProfileWidgetPublicData(
        int|string|array|object $bot,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WidgetPublicData
    {
        $_args = ['bot' => $bot];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->bots->getProfileWidgetPublicData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WidgetPublicData::class);
    }
}
