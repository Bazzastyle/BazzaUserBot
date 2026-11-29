<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateBotStarsSubscription attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotStarsSubscription.html
 *
 * @param int $user_id
 * @param string $payload
 * @param int $qts
 * @param bool $canceled
 * @param bool $payment_failed
 * @param bool $restored
 */
final readonly class UpdateBotStarsSubscription implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotStarsSubscription';
    public const FLAG_TRUE = ['canceled', 'payment_failed', 'restored'];

    public function __construct(
        public int $user_id,
        public string $payload,
        public int $qts,
        public bool $canceled = false,
        public bool $payment_failed = false,
        public bool $restored = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            qts: (int) ($data['qts'] ?? 0),
            canceled: (bool) ($data['canceled'] ?? false),
            payment_failed: (bool) ($data['payment_failed'] ?? false),
            restored: (bool) ($data['restored'] ?? false),
        );
    }
}
