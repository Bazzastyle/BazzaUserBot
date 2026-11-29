<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A story was successfully uploaded.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStoryID.html
 *
 * @param int $id The `id` that was attributed to the story.
 * @param int $random_id
 */
final readonly class UpdateStoryID implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStoryID';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $random_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            random_id: (int) ($data['random_id'] ?? 0),
        );
    }
}
