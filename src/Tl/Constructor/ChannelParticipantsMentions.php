<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This filter is used when looking for supergroup members to mention.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantsMentions.html
 *
 * @param string|null $q Filter by user name or username
 * @param int|null $top_msg_id Look only for users that posted in this
 *     [thread](https://core.telegram.org/api/threads)
 */
final readonly class ChannelParticipantsMentions implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipantsFilter
{
    use ConstructorTrait;

    public const TL = 'channelParticipantsMentions';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $q = null,
        public ?int $top_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            q: isset($data['q']) ? (string) $data['q'] : null,
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
        );
    }
}
