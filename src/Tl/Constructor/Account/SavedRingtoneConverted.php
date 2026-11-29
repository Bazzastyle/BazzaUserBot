<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The notification sound was not in MP3 format and was successfully converted and saved, use the
 *     returned Document to refer to the notification sound from now on
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.savedRingtoneConverted.html
 *
 * @param Type\Document $document The converted notification sound
 */
final readonly class SavedRingtoneConverted implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtone
{
    use ConstructorTrait;

    public const TL = 'account.savedRingtoneConverted';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $document,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
