<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Changes to emoji keywords
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiKeywordsDifference.html
 *
 * @param string $lang_code Language code for keywords
 * @param int $from_version Previous emoji keyword list version
 * @param int $version Current version of emoji keyword list
 * @param list<Type\EmojiKeyword> $keywords Emojis associated to keywords
 */
final readonly class EmojiKeywordsDifference implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeywordsDifference
{
    use ConstructorTrait;

    public const TL = 'emojiKeywordsDifference';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $lang_code,
        public int $from_version,
        public int $version,
        public array $keywords,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            lang_code: (string) ($data['lang_code'] ?? ''),
            from_version: (int) ($data['from_version'] ?? 0),
            version: (int) ($data['version'] ?? 0),
            keywords: Hydrator::list($data['keywords'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\EmojiKeyword::class),
        );
    }
}
