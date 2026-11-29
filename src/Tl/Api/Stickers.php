<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "stickers" (layer 234), tipizzati. Wrapper di $api->stickers->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Stickers
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Create a stickerset.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.createStickerSet.html
     *
     * @param Type\InputUser|int|string|array|object $user_id Stickerset owner
     * @param bool|null $masks Whether this is a mask stickerset
     * @param bool|null $emojis Whether this is a [custom
     *     emoji](https://core.telegram.org/api/custom-emoji) stickerset.
     * @param bool|null $text_color Whether the color of TGS custom emojis contained in this set should
     *     be changed to the text color when used in messages, the accent color
     *     if used as emoji status, white on chat photos, or another
     *     appropriate color based on context. For custom emoji stickersets
     *     only.
     * @param string|null $title Stickerset name, `1-64` chars
     * @param string|null $short_name Short name of sticker set, to be used in [sticker deep links
     *     »](https://core.telegram.org/api/links#stickerset-links). Can
     *     contain only english letters, digits and underscores. Must begin
     *     with a letter, can't contain consecutive underscores and, **if
     *     called by a bot**, must end in `"_by_<bot_username>"`.
     *     `<bot_username>` is case insensitive. 1-64 characters.
     * @param Type\InputDocument|array|object|null $thumb Thumbnail
     * @param list<Type\InputStickerSetItem>|null $stickers Stickers
     * @param string|null $software Used when [importing stickers using the sticker import
     *     SDKs](https://core.telegram.org/import-stickers), specifies the name
     *     of the software that created the stickers
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function createStickerSet(
        int|string|array|object $user_id,
        bool|null $masks = null,
        bool|null $emojis = null,
        bool|null $text_color = null,
        string|null $title = null,
        string|null $short_name = null,
        array|object|null $thumb = null,
        array|null $stickers = null,
        string|null $software = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['user_id' => $user_id];
        if ($masks !== null) {
            $_args['masks'] = $masks;
        }
        if ($emojis !== null) {
            $_args['emojis'] = $emojis;
        }
        if ($text_color !== null) {
            $_args['text_color'] = $text_color;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($short_name !== null) {
            $_args['short_name'] = $short_name;
        }
        if ($thumb !== null) {
            $_args['thumb'] = $thumb;
        }
        if ($stickers !== null) {
            $_args['stickers'] = $stickers;
        }
        if ($software !== null) {
            $_args['software'] = $software;
        }

        return Hydrator::object($this->mp->stickers->createStickerSet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Remove a sticker from the set where it belongs. The sticker set must have been created by the
     *     current user/bot.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.removeStickerFromSet.html
     *
     * @param Type\InputDocument|array|object $sticker The sticker to remove
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function removeStickerFromSet(
        array|object $sticker,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['sticker' => $sticker];

        return Hydrator::object($this->mp->stickers->removeStickerFromSet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Changes the absolute position of a sticker in the set to which it belongs. The sticker set
     *     must have been created by the current user/bot.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.changeStickerPosition.html
     *
     * @param Type\InputDocument|array|object $sticker The sticker
     * @param int|null $position The new position of the sticker, zero-based
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function changeStickerPosition(
        array|object $sticker,
        int|null $position = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['sticker' => $sticker];
        if ($position !== null) {
            $_args['position'] = $position;
        }

        return Hydrator::object($this->mp->stickers->changeStickerPosition(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Add a sticker to a stickerset. The sticker set must have been created by the current
     *     user/bot.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.addStickerToSet.html
     *
     * @param Type\InputStickerSet|array $stickerset The stickerset
     * @param Type\InputStickerSetItem|array $sticker The sticker
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function addStickerToSet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSetItem|array $sticker,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['stickerset' => $stickerset, 'sticker' => $sticker];

        return Hydrator::object($this->mp->stickers->addStickerToSet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Set stickerset thumbnail
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.setStickerSetThumb.html
     *
     * @param Type\InputStickerSet|array $stickerset Stickerset
     * @param Type\InputDocument|array|object|null $thumb Thumbnail (only for normal stickersets, not
     *     custom emoji stickersets).
     * @param int|null $thumb_document_id Only for [custom emoji
     *     stickersets](https://core.telegram.org/api/custom-emoji), ID
     *     of a custom emoji present in the set to use as thumbnail; pass
     *     0 to fallback to the first custom emoji of the set.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function setStickerSetThumb(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        array|object|null $thumb = null,
        int|null $thumb_document_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['stickerset' => $stickerset];
        if ($thumb !== null) {
            $_args['thumb'] = $thumb;
        }
        if ($thumb_document_id !== null) {
            $_args['thumb_document_id'] = $thumb_document_id;
        }

        return Hydrator::object($this->mp->stickers->setStickerSetThumb(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Check whether the given short name is available
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.checkShortName.html
     *
     * @param string|null $short_name Short name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function checkShortName(
        string|null $short_name = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($short_name !== null) {
            $_args['short_name'] = $short_name;
        }

        return (bool) $this->mp->stickers->checkShortName(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Suggests a short name for a given stickerpack name
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.suggestShortName.html
     *
     * @param string|null $title Sticker pack name
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Stickers\SuggestedShortName
     */
    public function suggestShortName(
        string|null $title = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Stickers\SuggestedShortName
    {
        $_args = [];
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return Hydrator::object($this->mp->stickers->suggestShortName(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Stickers\SuggestedShortName::class);
    }

    /**
     * Update the keywords, emojis or [mask
     *     coordinates](https://core.telegram.org/api/stickers#mask-stickers) of a sticker.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.changeSticker.html
     *
     * @param Type\InputDocument|array|object $sticker The sticker
     * @param string|null $emoji If set, updates the emoji list associated to the sticker
     * @param Type\MaskCoords|array|null $mask_coords If set, updates the [mask
     *     coordinates](https://core.telegram.org/api/stickers#mask-stickers)
     * @param string|null $keywords If set, updates the sticker keywords (separated by commas). Can't be
     *     provided for mask stickers.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function changeSticker(
        array|object $sticker,
        string|null $emoji = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\MaskCoords|array|null $mask_coords = null,
        string|null $keywords = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['sticker' => $sticker];
        if ($emoji !== null) {
            $_args['emoji'] = $emoji;
        }
        if ($mask_coords !== null) {
            $_args['mask_coords'] = $mask_coords;
        }
        if ($keywords !== null) {
            $_args['keywords'] = $keywords;
        }

        return Hydrator::object($this->mp->stickers->changeSticker(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Renames a stickerset.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.renameStickerSet.html
     *
     * @param Type\InputStickerSet|array $stickerset Stickerset to rename
     * @param string|null $title New stickerset title
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function renameStickerSet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        string|null $title = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['stickerset' => $stickerset];
        if ($title !== null) {
            $_args['title'] = $title;
        }

        return Hydrator::object($this->mp->stickers->renameStickerSet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }

    /**
     * Deletes a stickerset we created.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.deleteStickerSet.html
     *
     * @param Type\InputStickerSet|array $stickerset Stickerset to delete
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteStickerSet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet|array $stickerset,
        array $_extra = [],
    ): bool
    {
        $_args = ['stickerset' => $stickerset];

        return (bool) $this->mp->stickers->deleteStickerSet(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Replace a sticker in a [stickerset »](https://core.telegram.org/api/stickers).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/stickers.replaceSticker.html
     *
     * @param Type\InputDocument|array|object $sticker Old sticker document.
     * @param Type\InputStickerSetItem|array $new_sticker New sticker.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Messages\StickerSet
     */
    public function replaceSticker(
        array|object $sticker,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSetItem|array $new_sticker,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
    {
        $_args = ['sticker' => $sticker, 'new_sticker' => $new_sticker];

        return Hydrator::object($this->mp->stickers->replaceSticker(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet::class);
    }
}
