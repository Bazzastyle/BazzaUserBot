<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of reaction tag » names assigned by the user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedReactionTags.html
 *
 * @param list<Type\SavedReactionTag> $tags Saved reaction tags.
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation). Can also be
 *     manually regenerated, if needed, using the [custom algorithm specified here
 *     »](https://core.telegram.org/api/saved-messages#tags).
 */
final readonly class SavedReactionTags implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedReactionTags
{
    use ConstructorTrait;

    public const TL = 'messages.savedReactionTags';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $tags,
        public int $hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            tags: Hydrator::list($data['tags'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SavedReactionTag::class),
            hash: (int) ($data['hash'] ?? 0),
        );
    }
}
