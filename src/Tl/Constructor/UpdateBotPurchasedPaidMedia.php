<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bots only: a user has purchased a paid media.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotPurchasedPaidMedia.html
 *
 * @param int $user_id The user that bought the media
 * @param string $payload Payload passed by the bot in
 *     [inputMediaPaidMedia](https://docs.madelineproto.xyz/API_docs/constructors/inputMediaPaidMedia.html).`payload`
 * @param int $qts New **qts** value, see [updates »](https://core.telegram.org/api/updates) for
 *     more info.
 */
final readonly class UpdateBotPurchasedPaidMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotPurchasedPaidMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public string $payload,
        public int $qts,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            qts: (int) ($data['qts'] ?? 0),
        );
    }
}
