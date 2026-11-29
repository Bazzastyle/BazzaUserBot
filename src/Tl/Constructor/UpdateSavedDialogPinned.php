<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A saved message dialog was pinned/unpinned
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateSavedDialogPinned.html
 *
 * @param Type\DialogPeer $peer The dialog
 * @param bool $pinned Whether the dialog was pinned
 */
final readonly class UpdateSavedDialogPinned implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateSavedDialogPinned';
    public const FLAG_TRUE = ['pinned'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer $peer,
        public bool $pinned = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer::class),
            pinned: (bool) ($data['pinned'] ?? false),
        );
    }
}
