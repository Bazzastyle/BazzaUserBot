<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The bot requested the user to message them in private
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inlineBotSwitchPM.html
 *
 * @param string $text Text for the button that switches the user to a private chat with the bot and
 *     sends the bot a start message with the parameter `start_parameter` (can be
 *     empty)
 * @param string $start_param The parameter for the `/start parameter`
 */
final readonly class InlineBotSwitchPM implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineBotSwitchPM
{
    use ConstructorTrait;

    public const TL = 'inlineBotSwitchPM';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
        public string $start_param,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            start_param: (string) ($data['start_param'] ?? ''),
        );
    }
}
