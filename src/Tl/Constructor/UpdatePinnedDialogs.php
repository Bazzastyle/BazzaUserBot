<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Pinned dialogs were updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePinnedDialogs.html
 *
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 * @param list<Type\DialogPeer>|null $order New order of pinned dialogs
 */
final readonly class UpdatePinnedDialogs implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePinnedDialogs';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $folder_id = null,
        public ?array $order = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            order: isset($data['order']) ? Hydrator::list($data['order'], \Bazzastyle\BazzaUserBot\Tl\Type\DialogPeer::class) : null,
        );
    }
}
