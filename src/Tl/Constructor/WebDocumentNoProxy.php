<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Remote document that can be downloaded without proxying through telegram
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webDocumentNoProxy.html
 *
 * @param string $url Document URL
 * @param int $size File size
 * @param string $mime_type MIME type
 * @param list<Type\DocumentAttribute> $attributes Attributes for media types
 */
final readonly class WebDocumentNoProxy implements \Bazzastyle\BazzaUserBot\Tl\Type\WebDocument
{
    use ConstructorTrait;

    public const TL = 'webDocumentNoProxy';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $size,
        public string $mime_type,
        public array $attributes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            size: (int) ($data['size'] ?? 0),
            mime_type: (string) ($data['mime_type'] ?? ''),
            attributes: Hydrator::list($data['attributes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute::class),
        );
    }
}
