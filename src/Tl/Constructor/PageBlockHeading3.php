<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * pageBlockHeading3 attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockHeading3.html
 *
 * @param Type\RichText $text
 */
final readonly class PageBlockHeading3 implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockHeading3';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
        );
    }
}
