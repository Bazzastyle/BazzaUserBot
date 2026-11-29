<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * joinChatBotResultWebView attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/joinChatBotResultWebView.html
 *
 * @param string $url
 */
final readonly class JoinChatBotResultWebView implements \Bazzastyle\BazzaUserBot\Tl\Type\JoinChatBotResult
{
    use ConstructorTrait;

    public const TL = 'joinChatBotResultWebView';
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
