<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.feedMessagesNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.feedMessagesNotModified.html
 *
 * @param Type\FeedSettings $settings
 */
final readonly class FeedMessagesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\FeedMessages
{
    use ConstructorTrait;

    public const TL = 'feed.feedMessagesNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings $settings,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            settings: Hydrator::object($data['settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class),
        );
    }
}
