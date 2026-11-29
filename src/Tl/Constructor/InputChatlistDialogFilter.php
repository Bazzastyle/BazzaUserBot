<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Folder ID
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChatlistDialogFilter.html
 *
 * @param int $filter_id [Folder](https://core.telegram.org/api/folders) ID
 */
final readonly class InputChatlistDialogFilter implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChatlist
{
    use ConstructorTrait;

    public const TL = 'inputChatlistDialogFilter';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $filter_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter_id: (int) ($data['filter_id'] ?? 0),
        );
    }
}
