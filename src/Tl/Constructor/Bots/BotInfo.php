<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Bots;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Localized information about a bot.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bots.botInfo.html
 *
 * @param string $name Bot name
 * @param string $about Bot about text
 * @param string $description Bot description
 */
final readonly class BotInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Bots\BotInfo
{
    use ConstructorTrait;

    public const TL = 'bots.botInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $name,
        public string $about,
        public string $description,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            about: (string) ($data['about'] ?? ''),
            description: (string) ($data['description'] ?? ''),
        );
    }
}
