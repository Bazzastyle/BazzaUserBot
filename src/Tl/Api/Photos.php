<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "photos" (layer 234), tipizzati. Wrapper di $api->photos->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Photos
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Installs a previously uploaded photo as a profile photo.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/photos.updateProfilePhoto.html
     *
     * @param Type\InputPhoto|array|object $id Input photo
     * @param bool|null $fallback If set, the chosen profile photo will be shown to users that can't
     *     display your main profile photo due to your privacy settings.
     * @param Type\InputUser|int|string|array|object|null $bot Can contain info of a bot we own, to
     *     change the profile photo of that bot,
     *     instead of the current user.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Photos\Photo
     */
    public function updateProfilePhoto(
        array|object $id,
        bool|null $fallback = null,
        int|string|array|object|null $bot = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo
    {
        $_args = ['id' => $id];
        if ($fallback !== null) {
            $_args['fallback'] = $fallback;
        }
        if ($bot !== null) {
            $_args['bot'] = $bot;
        }

        return Hydrator::object($this->mp->photos->updateProfilePhoto(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo::class);
    }

    /**
     * Updates current user profile photo.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/photos.uploadProfilePhoto.html
     *
     * @param bool|null $fallback If set, the chosen profile photo will be shown to users that can't
     *     display your main profile photo due to your privacy settings.
     * @param Type\InputUser|int|string|array|object|null $bot Can contain info of a bot we own, to
     *     change the profile photo of that bot,
     *     instead of the current user.
     * @param Type\InputFile|string|array|object|null $file Profile photo
     * @param Type\InputFile|string|array|object|null $video [Animated profile
     *     picture](https://core.telegram.org/api/files#animated-profile-pictures)
     *     video
     * @param float|null $video_start_ts Floating point UNIX timestamp in seconds, indicating the frame
     *     of the video/sticker that should be used as static preview; can
     *     only be used if `video` or `video_emoji_markup` is set.
     * @param Type\VideoSize|array|null $video_emoji_markup Animated sticker profile picture, must
     *     contain either a
     *     [videoSizeEmojiMarkup](https://docs.madelineproto.xyz/API_docs/constructors/videoSizeEmojiMarkup.html)
     *     or a
     *     [videoSizeStickerMarkup](https://docs.madelineproto.xyz/API_docs/constructors/videoSizeStickerMarkup.html)
     *     constructor.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Photos\Photo
     */
    public function uploadProfilePhoto(
        bool|null $fallback = null,
        int|string|array|object|null $bot = null,
        string|array|object|null $file = null,
        string|array|object|null $video = null,
        float|null $video_start_ts = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize|array|null $video_emoji_markup = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo
    {
        $_args = [];
        if ($fallback !== null) {
            $_args['fallback'] = $fallback;
        }
        if ($bot !== null) {
            $_args['bot'] = $bot;
        }
        if ($file !== null) {
            $_args['file'] = $file;
        }
        if ($video !== null) {
            $_args['video'] = $video;
        }
        if ($video_start_ts !== null) {
            $_args['video_start_ts'] = $video_start_ts;
        }
        if ($video_emoji_markup !== null) {
            $_args['video_emoji_markup'] = $video_emoji_markup;
        }

        return Hydrator::object($this->mp->photos->uploadProfilePhoto(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo::class);
    }

    /**
     * Deletes profile photos. The method returns a list of successfully deleted photo IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/photos.deletePhotos.html
     *
     * @param list<Type\InputPhoto>|null $id Input photos to delete
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<int>
     */
    public function deletePhotos(
        array|null $id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return (array) Hydrator::deep($this->mp->photos->deletePhotos(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * Returns the list of user photos.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/photos.getUserPhotos.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User ID
     * @param int|null $offset Number of list elements to be skipped
     * @param int|null $max_id If a positive value was transferred, the method will return only photos
     *     with IDs less than the set one. This parameter is often useful when
     *     [refetching file references
     *     »](https://core.telegram.org/api/file-references), as in conjuction with
     *     `limit=1` and `offset=-1` the
     *     [photo](https://docs.madelineproto.xyz/API_docs/constructors/photo.html)
     *     object with the `id` specified in `max_id` can be fetched.
     * @param int|null $limit Number of list elements to be returned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Photos\Photos
     */
    public function getUserPhotos(
        int|string|array|object $user_id,
        int|null $offset = null,
        int|null $max_id = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photos
    {
        $_args = ['user_id' => $user_id];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($max_id !== null) {
            $_args['max_id'] = $max_id;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->photos->getUserPhotos(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photos::class);
    }

    /**
     * Upload a custom profile picture for a contact, or suggest a new profile picture to a contact.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/photos.uploadContactProfilePhoto.html
     *
     * @param Type\InputUser|int|string|array|object $user_id The contact
     * @param bool|null $suggest If set, will send a
     *     [messageActionSuggestProfilePhoto](https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestProfilePhoto.html)
     *     service message to `user_id`, suggesting them to use the specified
     *     profile picture; otherwise, will set a personal profile picture for the
     *     user (only visible to the current user).
     * @param bool|null $save If set, removes a previously set personal profile picture (does not affect
     *     suggested profile pictures, to remove them simply delete the
     *     [messageActionSuggestProfilePhoto](https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestProfilePhoto.html)
     *     service message with
     *     [messages.deleteMessages](https://docs.madelineproto.xyz/API_docs/methods/messages.deleteMessages.html)).
     * @param Type\InputFile|string|array|object|null $file Profile photo
     * @param Type\InputFile|string|array|object|null $video [Animated profile
     *     picture](https://core.telegram.org/api/files#animated-profile-pictures)
     *     video
     * @param float|null $video_start_ts Floating point UNIX timestamp in seconds, indicating the frame
     *     of the video/sticker that should be used as static preview; can
     *     only be used if `video` or `video_emoji_markup` is set.
     * @param Type\VideoSize|array|null $video_emoji_markup Animated sticker profile picture, must
     *     contain either a
     *     [videoSizeEmojiMarkup](https://docs.madelineproto.xyz/API_docs/constructors/videoSizeEmojiMarkup.html)
     *     or a
     *     [videoSizeStickerMarkup](https://docs.madelineproto.xyz/API_docs/constructors/videoSizeStickerMarkup.html)
     *     constructor.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Photos\Photo
     */
    public function uploadContactProfilePhoto(
        int|string|array|object $user_id,
        bool|null $suggest = null,
        bool|null $save = null,
        string|array|object|null $file = null,
        string|array|object|null $video = null,
        float|null $video_start_ts = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize|array|null $video_emoji_markup = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo
    {
        $_args = ['user_id' => $user_id];
        if ($suggest !== null) {
            $_args['suggest'] = $suggest;
        }
        if ($save !== null) {
            $_args['save'] = $save;
        }
        if ($file !== null) {
            $_args['file'] = $file;
        }
        if ($video !== null) {
            $_args['video'] = $video;
        }
        if ($video_start_ts !== null) {
            $_args['video_start_ts'] = $video_start_ts;
        }
        if ($video_emoji_markup !== null) {
            $_args['video_emoji_markup'] = $video_emoji_markup;
        }

        return Hydrator::object($this->mp->photos->uploadContactProfilePhoto(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo::class);
    }
}
