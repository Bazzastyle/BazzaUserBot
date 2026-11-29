<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User profile photo.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userProfilePhoto.html
 *
 * @param int $photo_id Identifier of the respective photo
 * @param int $dc_id DC ID where the photo is stored
 * @param bool $has_video Whether an [animated profile
 *     picture](https://core.telegram.org/api/files#animated-profile-pictures) is
 *     available for this user
 * @param bool $personal Whether this profile photo is only visible to us (i.e. it was set using
 *     [photos.uploadContactProfilePhoto](https://docs.madelineproto.xyz/API_docs/methods/photos.uploadContactProfilePhoto.html)).
 * @param string|null $stripped_thumb [Stripped
 *     thumbnail](https://core.telegram.org/api/files#stripped-thumbnails)
 */
final readonly class UserProfilePhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\UserProfilePhoto
{
    use ConstructorTrait;

    public const TL = 'userProfilePhoto';
    public const FLAG_TRUE = ['has_video', 'personal'];

    public function __construct(
        public int $photo_id,
        public int $dc_id,
        public bool $has_video = false,
        public bool $personal = false,
        public ?string $stripped_thumb = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo_id: (int) ($data['photo_id'] ?? 0),
            dc_id: (int) ($data['dc_id'] ?? 0),
            has_video: (bool) ($data['has_video'] ?? false),
            personal: (bool) ($data['personal'] ?? false),
            stripped_thumb: isset($data['stripped_thumb']) ? (string) $data['stripped_thumb'] : null,
        );
    }
}
