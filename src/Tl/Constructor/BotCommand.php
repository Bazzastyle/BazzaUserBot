<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a bot command that can be used in a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botCommand.html
 *
 * @param string $command `/command` name
 * @param string $description Description of the command
 * @param bool $ephemeral
 */
final readonly class BotCommand implements \Bazzastyle\BazzaUserBot\Tl\Type\BotCommand
{
    use ConstructorTrait;

    public const TL = 'botCommand';
    public const FLAG_TRUE = ['ephemeral'];

    public function __construct(
        public string $command,
        public string $description,
        public bool $ephemeral = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            command: (string) ($data['command'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            ephemeral: (bool) ($data['ephemeral'] ?? false),
        );
    }
}
