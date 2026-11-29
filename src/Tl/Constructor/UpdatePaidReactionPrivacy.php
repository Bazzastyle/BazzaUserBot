<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains the current default paid reaction privacy, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePaidReactionPrivacy.html
 *
 * @param Type\PaidReactionPrivacy $private Paid reaction privacy settings.
 */
final readonly class UpdatePaidReactionPrivacy implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePaidReactionPrivacy';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy $private,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            private: Hydrator::object($data['private'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy::class),
        );
    }
}
