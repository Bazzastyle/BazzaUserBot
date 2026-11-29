<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reference to a telegram channel
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockChannel.html
 *
 * @param Type\Chat $channel The channel/supergroup/chat
 */
final readonly class PageBlockChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Chat $channel,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel: Hydrator::object($data['channel'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
        );
    }
}
