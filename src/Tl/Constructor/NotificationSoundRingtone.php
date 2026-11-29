<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A specific previously uploaded notification sound should be used
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/notificationSoundRingtone.html
 *
 * @param int $id Document ID of notification sound uploaded using
 *     [account.uploadRingtone](https://docs.madelineproto.xyz/API_docs/methods/account.uploadRingtone.html)
 */
final readonly class NotificationSoundRingtone implements \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound
{
    use ConstructorTrait;

    public const TL = 'notificationSoundRingtone';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
        );
    }
}
