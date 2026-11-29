<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Photos;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incomplete list of photos with auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photos.photosSlice.html
 *
 * @param int $count Total number of photos
 * @param list<Type\Photo> $photos List of photos
 * @param list<Type\User> $users List of mentioned users
 */
final readonly class PhotosSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photos
{
    use ConstructorTrait;

    public const TL = 'photos.photosSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $photos,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            photos: Hydrator::list($data['photos'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
