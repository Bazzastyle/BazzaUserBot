<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A list of saved notification sounds
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.savedRingtones.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param list<Type\Document> $ringtones Saved notification sounds
 */
final readonly class SavedRingtones implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedRingtones
{
    use ConstructorTrait;

    public const TL = 'account.savedRingtones';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $ringtones,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            ringtones: Hydrator::list($data['ringtones'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
        );
    }
}
