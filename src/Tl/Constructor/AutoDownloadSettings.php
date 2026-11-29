<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Autodownload settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/autoDownloadSettings.html
 *
 * @param int $photo_size_max Maximum size of photos to preload
 * @param int $video_size_max Maximum size of videos to preload
 * @param int $file_size_max Maximum size of other files to preload
 * @param int $video_upload_maxbitrate Maximum suggested bitrate for **uploading** videos
 * @param int $small_queue_active_operations_max A limit, specifying the maximum number of files
 *     that should be downloaded in parallel from the same
 *     DC, for files smaller than 20MB.
 * @param int $large_queue_active_operations_max A limit, specifying the maximum number of files
 *     that should be downloaded in parallel from the same
 *     DC, for files bigger than 20MB.
 * @param bool $disabled Disable automatic media downloads?
 * @param bool $video_preload_large Whether to preload the first seconds of videos larger than the
 *     specified limit
 * @param bool $audio_preload_next Whether to preload the next audio track when you're listening to
 *     music
 * @param bool $phonecalls_less_data Whether to enable data saving mode in phone calls
 * @param bool $stories_preload Whether to preload [stories](https://core.telegram.org/api/stories);
 *     in particular, the first
 *     [documentAttributeVideo](https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeVideo.html).`preload_prefix_size`
 *     bytes of story videos should be preloaded.
 */
final readonly class AutoDownloadSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings
{
    use ConstructorTrait;

    public const TL = 'autoDownloadSettings';
    public const FLAG_TRUE = ['disabled', 'video_preload_large', 'audio_preload_next', 'phonecalls_less_data', 'stories_preload'];

    public function __construct(
        public int $photo_size_max,
        public int $video_size_max,
        public int $file_size_max,
        public int $video_upload_maxbitrate,
        public int $small_queue_active_operations_max,
        public int $large_queue_active_operations_max,
        public bool $disabled = false,
        public bool $video_preload_large = false,
        public bool $audio_preload_next = false,
        public bool $phonecalls_less_data = false,
        public bool $stories_preload = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo_size_max: (int) ($data['photo_size_max'] ?? 0),
            video_size_max: (int) ($data['video_size_max'] ?? 0),
            file_size_max: (int) ($data['file_size_max'] ?? 0),
            video_upload_maxbitrate: (int) ($data['video_upload_maxbitrate'] ?? 0),
            small_queue_active_operations_max: (int) ($data['small_queue_active_operations_max'] ?? 0),
            large_queue_active_operations_max: (int) ($data['large_queue_active_operations_max'] ?? 0),
            disabled: (bool) ($data['disabled'] ?? false),
            video_preload_large: (bool) ($data['video_preload_large'] ?? false),
            audio_preload_next: (bool) ($data['audio_preload_next'] ?? false),
            phonecalls_less_data: (bool) ($data['phonecalls_less_data'] ?? false),
            stories_preload: (bool) ($data['stories_preload'] ?? false),
        );
    }
}
