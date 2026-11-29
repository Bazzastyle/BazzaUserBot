<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A forum topic was edited
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionEditTopic.html
 *
 * @param Type\ForumTopic $prev_topic Previous topic information
 * @param Type\ForumTopic $new_topic New topic information
 */
final readonly class ChannelAdminLogEventActionEditTopic implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionEditTopic';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic $prev_topic,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic $new_topic,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_topic: Hydrator::object($data['prev_topic'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
            new_topic: Hydrator::object($data['new_topic'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
        );
    }
}
