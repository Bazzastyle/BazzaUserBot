<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Document location (video, voice, audio, basically every type except photo)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputDocumentFileLocation.html
 *
 * @param int $id Document ID
 * @param int $access_hash **access_hash** parameter from the
 *     [document](https://docs.madelineproto.xyz/API_docs/constructors/document.html)
 *     constructor
 * @param string $file_reference [File reference](https://core.telegram.org/api/file-references)
 * @param string $thumb_size Thumbnail size to download the thumbnail
 */
final readonly class InputDocumentFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputDocumentFileLocation';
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
