<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new quick reply shortcut » was created.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNewQuickReply.html
 *
 * @param Type\QuickReply $quick_reply Quick reply shortcut.
 */
final readonly class UpdateNewQuickReply implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNewQuickReply';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\QuickReply $quick_reply,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            quick_reply: Hydrator::object($data['quick_reply'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\QuickReply::class),
        );
    }
}
