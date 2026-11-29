<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A giveaway was started.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionGiveawayLaunch.html
 *
 * @param int|null $stars For [Telegram Star
 *     giveaways](https://core.telegram.org/api/stars#star-giveaways), the total
 *     number of Telegram Stars being given away.
 */
final readonly class MessageActionGiveawayLaunch implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionGiveawayLaunch';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $stars = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: isset($data['stars']) ? (int) $data['stars'] : null,
        );
    }
}
