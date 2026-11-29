<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Document
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/document.html
 *
 * @param int $id Document ID
 * @param int $access_hash Check sum, dependent on document ID
 * @param string $file_reference [File reference](https://core.telegram.org/api/file-references)
 * @param int $date Creation date
 * @param string $mime_type MIME type
 * @param int $size Size
 * @param int $dc_id DC ID
 * @param list<Type\DocumentAttribute> $attributes Attributes
 * @param list<Type\PhotoSize>|null $thumbs Thumbnails
 * @param list<Type\VideoSize>|null $video_thumbs Video thumbnails
 */
final readonly class Document implements \Bazzastyle\BazzaUserBot\Tl\Type\Document
{
    use ConstructorTrait;

    public const TL = 'document';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $file_reference,
        public int $date,
        public string $mime_type,
        public int $size,
        public int $dc_id,
        public array $attributes,
        public ?array $thumbs = null,
        public ?array $video_thumbs = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            file_reference: (string) ($data['file_reference'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            mime_type: (string) ($data['mime_type'] ?? ''),
            size: (int) ($data['size'] ?? 0),
            dc_id: (int) ($data['dc_id'] ?? 0),
            attributes: Hydrator::list($data['attributes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute::class),
            thumbs: isset($data['thumbs']) ? Hydrator::list($data['thumbs'], \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize::class) : null,
            video_thumbs: isset($data['video_thumbs']) ? Hydrator::list($data['video_thumbs'], \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize::class) : null,
        );
    }
}
