<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A suggested post » was accepted and posted or scheduled, but either the channel deleted the
 *     posted/scheduled post before stars_suggested_post_age_min seconds have elapsed, or the user
 *     refunded the payment for the stars used to pay for the suggested post.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestedPostRefund.html
 *
 * @param bool $payer_initiated If set, the user refunded the payment for the stars used to pay for
 *     the suggested post.
 */
final readonly class MessageActionSuggestedPostRefund implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSuggestedPostRefund';
    public const FLAG_TRUE = ['payer_initiated'];

    public function __construct(
        public bool $payer_initiated = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            payer_initiated: (bool) ($data['payer_initiated'] ?? false),
        );
    }
}
