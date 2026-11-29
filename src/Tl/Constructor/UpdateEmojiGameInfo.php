<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateEmojiGameInfo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEmojiGameInfo.html
 *
 * @param Type\Messages\EmojiGameInfo $info
 */
final readonly class UpdateEmojiGameInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEmojiGameInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameInfo $info,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            info: Hydrator::object($data['info'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Messages\EmojiGameInfo::class),
        );
    }
}
