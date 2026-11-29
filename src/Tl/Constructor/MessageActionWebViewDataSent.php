<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Data from an opened reply keyboard bot mini app was relayed to the bot that owns it (user side
 *     service message).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionWebViewDataSent.html
 *
 * @param string $text Text of the
 *     [keyboardButtonSimpleWebView](https://docs.madelineproto.xyz/API_docs/constructors/keyboardButtonSimpleWebView.html)
 *     that was pressed to open the web app.
 */
final readonly class MessageActionWebViewDataSent implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionWebViewDataSent';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
        );
    }
}
