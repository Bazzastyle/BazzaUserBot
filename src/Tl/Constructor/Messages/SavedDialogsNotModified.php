<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The saved dialogs haven't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedDialogsNotModified.html
 *
 * @param int $count Number of [saved dialogs](https://core.telegram.org/api/saved-messages) found
 *     server-side by the query
 */
final readonly class SavedDialogsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs
{
    use ConstructorTrait;

    public const TL = 'messages.savedDialogsNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
        );
    }
}
