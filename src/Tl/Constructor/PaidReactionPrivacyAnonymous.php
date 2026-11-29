<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Send paid reactions anonymously.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paidReactionPrivacyAnonymous.html
 */
final readonly class PaidReactionPrivacyAnonymous implements \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy
{
    use ConstructorTrait;

    public const TL = 'paidReactionPrivacyAnonymous';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
