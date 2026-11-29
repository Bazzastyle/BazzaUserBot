<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New photo to be set as group profile photo.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChatUploadedPhoto.html
 *
 * @param Type\InputFile|null $file File saved in parts using the method
 *     [upload.saveFilePart](https://docs.madelineproto.xyz/API_docs/methods/upload.saveFilePart.html)
 * @param Type\InputFile|null $video Square video for animated profile picture
 * @param float|null $video_start_ts Floating point UNIX timestamp in seconds, indicating the frame
 *     of the video/sticker that should be used as static preview; can
 *     only be used if `video` or `video_emoji_markup` is set.
 * @param Type\VideoSize|null $video_emoji_markup Animated sticker profile picture, must contain
 *     either a
 *     [videoSizeEmojiMarkup](https://docs.madelineproto.xyz/API_docs/constructors/videoSizeEmojiMarkup.html)
 *     or a
 *     [videoSizeStickerMarkup](https://docs.madelineproto.xyz/API_docs/constructors/videoSizeStickerMarkup.html)
 *     constructor.
 */
final readonly class InputChatUploadedPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChatPhoto
{
    use ConstructorTrait;

    public const TL = 'inputChatUploadedPhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputFile $file = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputFile $video = null,
        public ?float $video_start_ts = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\VideoSize $video_emoji_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            file: isset($data['file']) ? Hydrator::object($data['file'], \Bazzastyle\BazzaUserBot\Tl\Type\InputFile::class) : null,
            video: isset($data['video']) ? Hydrator::object($data['video'], \Bazzastyle\BazzaUserBot\Tl\Type\InputFile::class) : null,
            video_start_ts: isset($data['video_start_ts']) ? (float) $data['video_start_ts'] : null,
            video_emoji_markup: isset($data['video_emoji_markup']) ? Hydrator::object($data['video_emoji_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize::class) : null,
        );
    }
}
