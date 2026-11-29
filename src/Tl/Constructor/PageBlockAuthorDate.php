<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Author and date of creation of article
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockAuthorDate.html
 *
 * @param Type\RichText $author Author name
 * @param int $published_date Date of publication
 */
final readonly class PageBlockAuthorDate implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockAuthorDate';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $author,
        public int $published_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            author: Hydrator::object($data['author'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            published_date: (int) ($data['published_date'] ?? 0),
        );
    }
}
