<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This user requires us to pay the specified amount of Telegram Stars to send them a message, see
 *     here » for the full flow.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requirementToContactPaidMessages.html
 *
 * @param int $stars_amount The required amount of [Telegram
 *     Stars](https://core.telegram.org/api/stars).
 */
final readonly class RequirementToContactPaidMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\RequirementToContact
{
    use ConstructorTrait;

    public const TL = 'requirementToContactPaidMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $stars_amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars_amount: (int) ($data['stars_amount'] ?? 0),
        );
    }
}
