<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The notification sound was already in MP3 format and was saved without any modification
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.savedRingtone.html
 */
final readonly class SavedRingtone implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtone
{
    use ConstructorTrait;

    public const TL = 'account.savedRingtone';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
