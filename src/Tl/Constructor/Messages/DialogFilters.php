<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Folder and folder tags information
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.dialogFilters.html
 *
 * @param list<Type\DialogFilter> $filters Folders.
 * @param bool $tags_enabled Whether [folder
 *     tags](https://core.telegram.org/api/folders#folder-tags) are enabled.
 */
final readonly class DialogFilters implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DialogFilters
{
    use ConstructorTrait;

    public const TL = 'messages.dialogFilters';
    public const FLAG_TRUE = ['tags_enabled'];

    public function __construct(
        public array $filters,
        public bool $tags_enabled = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filters: Hydrator::list($data['filters'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter::class),
            tags_enabled: (bool) ($data['tags_enabled'] ?? false),
        );
    }
}
