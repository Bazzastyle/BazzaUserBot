<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Use this object to download a photo with upload.getFile method
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPhotoFileLocation.html
 *
 * @param int $id Photo ID, obtained from the
 *     [photo](https://docs.madelineproto.xyz/API_docs/constructors/photo.html) object
 * @param int $access_hash Photo's access hash, obtained from the
 *     [photo](https://docs.madelineproto.xyz/API_docs/constructors/photo.html)
 *     object
 * @param string $file_reference [File reference](https://core.telegram.org/api/file-references)
 * @param string $thumb_size The
 *     [PhotoSize](https://docs.madelineproto.xyz/API_docs/types/PhotoSize.html)
 *     to download: must be set to the `type` field of the desired PhotoSize
 *     object of the
 *     [photo](https://docs.madelineproto.xyz/API_docs/constructors/photo.html)
 */
final readonly class InputPhotoFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputPhotoFileLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $file_reference,
        public string $thumb_size,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            file_reference: (string) ($data['file_reference'] ?? ''),
            thumb_size: (string) ($data['thumb_size'] ?? ''),
        );
    }
}
