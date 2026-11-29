<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new folder was added
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDialogFilter.html
 *
 * @param int $id [Folder](https://core.telegram.org/api/folders) ID
 * @param Type\DialogFilter|null $filter [Folder](https://core.telegram.org/api/folders) info
 */
final readonly class UpdateDialogFilter implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDialogFilter';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter $filter = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            filter: isset($data['filter']) ? Hydrator::object($data['filter'], \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter::class) : null,
        );
    }
}
