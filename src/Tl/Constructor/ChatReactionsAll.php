<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * All reactions or all non-custom reactions are allowed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatReactionsAll.html
 *
 * @param bool $allow_custom Whether to allow custom reactions
 */
final readonly class ChatReactionsAll implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions
{
    use ConstructorTrait;

    public const TL = 'chatReactionsAll';
    public const FLAG_TRUE = ['allow_custom'];

    public function __construct(
        public bool $allow_custom = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            allow_custom: (bool) ($data['allow_custom'] ?? false),
        );
    }
}
