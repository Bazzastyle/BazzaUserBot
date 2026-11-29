<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.emojiGameOutcome attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.emojiGameOutcome.html
 *
 * @param string $seed
 * @param int $stake_ton_amount
 * @param int $ton_amount
 */
final readonly class EmojiGameOutcome implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameOutcome
{
    use ConstructorTrait;

    public const TL = 'messages.emojiGameOutcome';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $seed,
        public int $stake_ton_amount,
        public int $ton_amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            seed: (string) ($data['seed'] ?? ''),
            stake_ton_amount: (int) ($data['stake_ton_amount'] ?? 0),
            ton_amount: (int) ($data['ton_amount'] ?? 0),
        );
    }
}
