<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Pinned saved dialogs » were updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePinnedSavedDialogs.html
 *
 * @param list<Type\DialogPeer>|null $order New order of pinned saved dialogs
 */
final readonly class UpdatePinnedSavedDialogs implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePinnedSavedDialogs';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?array $order = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            order: isset($data['order']) ? Hydrator::list($data['order'], \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer::class) : null,
        );
    }
}
