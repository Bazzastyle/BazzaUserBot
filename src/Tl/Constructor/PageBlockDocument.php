<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * pageBlockDocument attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockDocument.html
 *
 * @param int $document_id
 * @param Type\PageCaption $caption
 */
final readonly class PageBlockDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockDocument';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
        );
    }
}
