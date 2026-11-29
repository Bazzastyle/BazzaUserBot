<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Page caption
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageCaption.html
 *
 * @param Type\RichText $text Caption
 * @param Type\RichText $credit Credits
 */
final readonly class PageCaption implements \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption
{
    use ConstructorTrait;

    public const TL = 'pageCaption';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $credit,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            credit: Hydrator::object($data['credit'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
        );
    }
}
