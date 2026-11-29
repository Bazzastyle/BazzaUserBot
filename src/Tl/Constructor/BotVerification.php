<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a bot verification icon ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botVerification.html
 *
 * @param int $bot_id ID of the bot that verified this peer
 * @param int $icon Verification icon
 * @param Type\TextWithEntities $description
 */
final readonly class BotVerification implements \Bazzastyle\BazzaUserBot\Tl\Type\BotVerification
{
    use ConstructorTrait;

    public const TL = 'botVerification';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public int $icon,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $description,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            icon: (int) ($data['icon'] ?? 0),
            description: Hydrator::object($data['description'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
        );
    }
}
