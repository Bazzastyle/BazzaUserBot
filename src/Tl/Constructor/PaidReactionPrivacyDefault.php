<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Uses the default reaction privacy, set using messages.togglePaidReactionPrivacy.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paidReactionPrivacyDefault.html
 */
final readonly class PaidReactionPrivacyDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy
{
    use ConstructorTrait;

    public const TL = 'paidReactionPrivacyDefault';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
