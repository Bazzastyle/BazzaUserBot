<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a saved dialog ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/savedDialog.html
 *
 * @param Type\Peer $peer The dialog
 * @param int $top_message The latest message ID
 * @param bool $pinned Is the dialog pinned
 */
final readonly class SavedDialog implements \Bazzastyle\BazzaUserBot\Tl\Type\SavedDialog
{
    use ConstructorTrait;

    public const TL = 'savedDialog';
    public const FLAG_TRUE = ['pinned'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $top_message,
        public bool $pinned = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            top_message: (int) ($data['top_message'] ?? 0),
            pinned: (bool) ($data['pinned'] ?? false),
        );
    }
}
