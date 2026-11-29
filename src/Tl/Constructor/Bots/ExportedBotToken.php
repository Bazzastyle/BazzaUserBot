<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Bots;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * bots.exportedBotToken attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bots.exportedBotToken.html
 *
 * @param string $token
 */
final readonly class ExportedBotToken implements \Bazzastyle\BazzaUserBot\Tl\Type\Bots\ExportedBotToken
{
    use ConstructorTrait;

    public const TL = 'bots.exportedBotToken';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            token: (string) ($data['token'] ?? ''),
        );
    }
}
