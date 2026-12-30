<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feedItemMessageGroup attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feedItemMessageGroup.html
 *
 * @param list<Type\Message> $messages
 */
final readonly class FeedItemMessageGroup implements \Bazzastyle\BazzaUserBot\Tl\Type\FeedItem
{
    use ConstructorTrait;

    public const TL = 'feedItemMessageGroup';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $messages,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
        );
    }
}
