<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * ID of a specific chat import session, click here for more info ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.historyImport.html
 *
 * @param int $id [History import ID](https://core.telegram.org/api/import)
 */
final readonly class HistoryImport implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\HistoryImport
{
    use ConstructorTrait;

    public const TL = 'messages.historyImport';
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
