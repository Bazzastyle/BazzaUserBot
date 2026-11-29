<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Admin log event
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEvent.html
 *
 * @param int $id Event ID
 * @param int $date Date
 * @param int $user_id User ID
 * @param Type\ChannelAdminLogEventAction $action Action
 */
final readonly class ChannelAdminLogEvent implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEvent
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEvent';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $date,
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction $action,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            user_id: (int) ($data['user_id'] ?? 0),
            action: Hydrator::object($data['action'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction::class),
        );
    }
}
