<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bot menu button that opens a web app when clicked.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botMenuButton.html
 *
 * @param string $text Title to be displayed on the menu button instead of 'Menu'
 * @param string $url URL of a [web app](https://core.telegram.org/api/bots/webapps) to open when
 *     the user clicks on the button
 */
final readonly class BotMenuButton implements \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton
{
    use ConstructorTrait;

    public const TL = 'botMenuButton';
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
