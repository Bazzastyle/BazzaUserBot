<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A forum topic was created
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionCreateTopic.html
 *
 * @param Type\ForumTopic $topic The [forum topic](https://core.telegram.org/api/forum#forum-topics)
 *     that was created
 */
final readonly class ChannelAdminLogEventActionCreateTopic implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionCreateTopic';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic $topic,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            topic: Hydrator::object($data['topic'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
        );
    }
}
