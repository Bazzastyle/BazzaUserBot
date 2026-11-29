<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified gift cannot be sent yet for the specified reason.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.checkCanSendGiftResultFail.html
 *
 * @param Type\TextWithEntities $reason The reason why it can't be sent yet.
 */
final readonly class CheckCanSendGiftResultFail implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckCanSendGiftResult
{
    use ConstructorTrait;

    public const TL = 'payments.checkCanSendGiftResultFail';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $reason,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reason: Hydrator::object($data['reason'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
        );
    }
}
