<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * shareThemeEmojiBackdrop attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/shareThemeEmojiBackdrop.html
 *
 * @param int|null $backdrop_id
 * @param list<Type\Reaction>|null $emojis
 */
final readonly class ShareThemeEmojiBackdrop implements \Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme
{
    use ConstructorTrait;

    public const TL = 'shareThemeEmojiBackdrop';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $backdrop_id = null,
        public ?array $emojis = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            backdrop_id: isset($data['backdrop_id']) ? (int) $data['backdrop_id'] : null,
            emojis: isset($data['emojis']) ? Hydrator::list($data['emojis'], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class) : null,
        );
    }
}
