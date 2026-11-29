<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputMediaStakeDice attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaStakeDice.html
 *
 * @param string $game_hash
 * @param int $ton_amount
 * @param string $client_seed
 */
final readonly class InputMediaStakeDice implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaStakeDice';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $game_hash,
        public int $ton_amount,
        public string $client_seed,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            game_hash: (string) ($data['game_hash'] ?? ''),
            ton_amount: (int) ($data['ton_amount'] ?? 0),
            client_seed: (string) ($data['client_seed'] ?? ''),
        );
    }
}
