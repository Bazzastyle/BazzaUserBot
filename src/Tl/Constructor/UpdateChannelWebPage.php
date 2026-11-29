<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A webpage preview of a link in a channel/supergroup message was generated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelWebPage.html
 *
 * @param int $channel_id [Channel/supergroup](https://core.telegram.org/api/channel) ID
 * @param Type\WebPage $webpage Generated webpage preview
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 */
final readonly class UpdateChannelWebPage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelWebPage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\WebPage $webpage,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            webpage: Hydrator::object($data['webpage'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WebPage::class),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
