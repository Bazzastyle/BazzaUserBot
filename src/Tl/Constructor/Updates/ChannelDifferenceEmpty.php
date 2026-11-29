<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * There are no new updates
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.channelDifferenceEmpty.html
 *
 * @param int $pts The latest [PTS](https://core.telegram.org/api/updates)
 * @param bool $final Whether there are more updates that must be fetched (always false)
 * @param int|null $timeout Clients are supposed to refetch the channel difference after timeout
 *     seconds have elapsed, if the user is [currently viewing the chat, see
 *     here
 *     »](https://core.telegram.org/api/updates#subscribing-to-updates-of-channels-supergroups)
 *     for more info.
 */
final readonly class ChannelDifferenceEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\ChannelDifference
{
    use ConstructorTrait;

    public const TL = 'updates.channelDifferenceEmpty';
    public const FLAG_TRUE = ['final'];

    public function __construct(
        public int $pts,
        public bool $final = false,
        public ?int $timeout = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            final: (bool) ($data['final'] ?? false),
            timeout: isset($data['timeout']) ? (int) $data['timeout'] : null,
        );
    }
}
