<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * buttonTypeSimpleWebView attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/buttonTypeSimpleWebView.html
 *
 * @param string $url
 */
final readonly class ButtonTypeSimpleWebView implements \Bazzastyle\BazzaUserBot\Tl\Type\ButtonType
{
    use ConstructorTrait;

    public const TL = 'buttonTypeSimpleWebView';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
