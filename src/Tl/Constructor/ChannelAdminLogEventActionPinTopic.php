<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A forum topic was pinned or unpinned
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionPinTopic.html
 *
 * @param Type\ForumTopic|null $prev_topic Previous topic information
 * @param Type\ForumTopic|null $new_topic New topic information
 */
final readonly class ChannelAdminLogEventActionPinTopic implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionPinTopic';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic $prev_topic = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic $new_topic = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_topic: isset($data['prev_topic']) ? Hydrator::object($data['prev_topic'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
            new_topic: isset($data['new_topic']) ? Hydrator::object($data['new_topic'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
