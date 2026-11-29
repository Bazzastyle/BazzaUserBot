<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Transfer stars from the balance of a user account connected to a business bot, to the balance of
 *     the business bot, see here » for more info on the full flow.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceBusinessBotTransferStars.html
 *
 * @param Type\InputUser $bot Always
 *     [inputUserSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputUserSelf.html).
 * @param int $stars The number of stars to transfer.
 */
final readonly class InputInvoiceBusinessBotTransferStars implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceBusinessBotTransferStars';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputUser $bot,
        public int $stars,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot: Hydrator::object($data['bot'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
            stars: (int) ($data['stars'] ?? 0),
        );
    }
}
