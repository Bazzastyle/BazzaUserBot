<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Deleted emoji keyword
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiKeywordDeleted.html
 *
 * @param string $keyword Keyword
 * @param list<string> $emoticons Emojis that were associated to keyword
 */
final readonly class EmojiKeywordDeleted implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeyword
{
    use ConstructorTrait;

    public const TL = 'emojiKeywordDeleted';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $keyword,
        public array $emoticons,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            keyword: (string) ($data['keyword'] ?? ''),
            emoticons: (array) Hydrator::deep($data['emoticons'] ?? []),
        );
    }
}
