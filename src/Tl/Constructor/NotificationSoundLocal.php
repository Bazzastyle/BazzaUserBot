<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a specific local notification sound should be used
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/notificationSoundLocal.html
 *
 * @param string $title Notification sound title
 * @param string $data Notification sound identifier (arbitrary data used by the client to identify
 *     a specific local notification sound)
 */
final readonly class NotificationSoundLocal implements \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound
{
    use ConstructorTrait;

    public const TL = 'notificationSoundLocal';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public string $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            data: (string) ($data['data'] ?? ''),
        );
    }
}
