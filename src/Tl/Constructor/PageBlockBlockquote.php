<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Quote (equivalent to the HTML <blockquote>)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockBlockquote.html
 *
 * @param Type\RichText $text Quote contents
 * @param Type\RichText $caption Caption
 * @param bool $collapsed
 */
final readonly class PageBlockBlockquote implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockBlockquote';
    public const FLAG_TRUE = ['collapsed'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $caption,
        public bool $collapsed = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            collapsed: (bool) ($data['collapsed'] ?? false),
        );
    }
}
