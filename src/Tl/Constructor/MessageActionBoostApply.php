<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Some boosts » were applied to the channel or supergroup.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionBoostApply.html
 *
 * @param int $boosts Number of applied [boosts](https://core.telegram.org/api/boost).
 */
final readonly class MessageActionBoostApply implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionBoostApply';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $boosts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            boosts: (int) ($data['boosts'] ?? 0),
        );
    }
}
