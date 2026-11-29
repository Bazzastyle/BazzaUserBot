<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Specifies an inline mode mini app button, shown on top of the inline query results list.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineBotWebView.html
 *
 * @param string $text Text of the button
 * @param string $url Webapp URL
 */
final readonly class InlineBotWebView implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineBotWebView
{
    use ConstructorTrait;

    public const TL = 'inlineBotWebView';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            url: (string) ($data['url'] ?? ''),
        );
    }
}
