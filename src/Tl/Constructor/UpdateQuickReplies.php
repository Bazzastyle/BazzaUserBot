<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about or the order of quick reply shortcuts » was changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateQuickReplies.html
 *
 * @param list<Type\QuickReply> $quick_replies New quick reply shortcut order and information.
 */
final readonly class UpdateQuickReplies implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateQuickReplies';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $quick_replies,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            quick_replies: Hydrator::list($data['quick_replies'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\QuickReply::class),
        );
    }
}
