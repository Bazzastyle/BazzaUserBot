<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of IDs of songs (document.ids) currently pinned on our profile, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.savedMusicIds.html
 *
 * @param list<int> $ids Full list of
 *     [document](https://docs.madelineproto.xyz/API_docs/constructors/document.html).`id`s
 */
final readonly class SavedMusicIds implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SavedMusicIds
{
    use ConstructorTrait;

    public const TL = 'account.savedMusicIds';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $ids,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            ids: (array) Hydrator::deep($data['ids'] ?? []),
        );
    }
}
