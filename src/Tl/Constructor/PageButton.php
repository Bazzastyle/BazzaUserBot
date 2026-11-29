<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * pageButton attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageButton.html
 *
 * @param Type\RichText $text
 * @param Type\InlineButtonType $type
 * @param Type\RichButtonStyle|null $style
 */
final readonly class PageButton implements \Bazzastyle\BazzaUserBot\Tl\Type\PageButton
{
    use ConstructorTrait;

    public const TL = 'pageButton';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType $type,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RichButtonStyle $style = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType::class),
            style: isset($data['style']) ? Hydrator::object($data['style'], \Bazzastyle\BazzaUserBot\Tl\Type\RichButtonStyle::class) : null,
        );
    }
}
