<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Dialogs haven't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.dialogsNotModified.html
 *
 * @param int $count Number of dialogs found server-side by the query
 */
final readonly class DialogsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Dialogs
{
    use ConstructorTrait;

    public const TL = 'messages.dialogsNotModified';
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
