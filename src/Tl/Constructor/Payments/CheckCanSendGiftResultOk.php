<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified gift can be sent.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.checkCanSendGiftResultOk.html
 */
final readonly class CheckCanSendGiftResultOk implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckCanSendGiftResult
{
    use ConstructorTrait;

    public const TL = 'payments.checkCanSendGiftResultOk';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
