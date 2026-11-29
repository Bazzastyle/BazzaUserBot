<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The phone call was ended normally
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallDiscardReasonHangup.html
 */
final readonly class PhoneCallDiscardReasonHangup implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason
{
    use ConstructorTrait;

    public const TL = 'phoneCallDiscardReasonHangup';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
