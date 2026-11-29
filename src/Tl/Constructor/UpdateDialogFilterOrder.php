<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New folder order
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDialogFilterOrder.html
 *
 * @param list<int> $order Ordered [folder IDs](https://core.telegram.org/api/folders)
 */
final readonly class UpdateDialogFilterOrder implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDialogFilterOrder';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $order,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            order: (array) Hydrator::deep($data['order'] ?? []),
        );
    }
}
