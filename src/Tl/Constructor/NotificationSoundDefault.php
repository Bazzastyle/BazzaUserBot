<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates the default notification sound should be used
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/notificationSoundDefault.html
 */
final readonly class NotificationSoundDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound
{
    use ConstructorTrait;

    public const TL = 'notificationSoundDefault';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
