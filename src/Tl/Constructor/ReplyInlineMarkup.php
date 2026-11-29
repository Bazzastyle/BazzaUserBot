<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bot or inline keyboard
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/replyInlineMarkup.html
 *
 * @param list<Type\KeyboardInlineButtonRow> $rows Bot or inline keyboard rows
 * @param bool $force_reply
 */
final readonly class ReplyInlineMarkup implements \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup
{
    use ConstructorTrait;

    public const TL = 'replyInlineMarkup';
    public const FLAG_TRUE = ['force_reply'];

    public function __construct(
        public array $rows,
        public bool $force_reply = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rows: Hydrator::list($data['rows'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\KeyboardInlineButtonRow::class),
            force_reply: (bool) ($data['force_reply'] ?? false),
        );
    }
}
