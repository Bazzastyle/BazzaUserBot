<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPhoneCall.html
 *
 * @param int $call_id Call ID
 * @param bool $video Is this a video call?
 * @param Type\PhoneCallDiscardReason|null $reason If the call has ended, the reason why it ended
 * @param int|null $duration Duration of the call in seconds
 */
final readonly class MessageActionPhoneCall implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPhoneCall';
    public const FLAG_TRUE = ['video'];

    public function __construct(
        public int $call_id,
        public bool $video = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason $reason = null,
        public ?int $duration = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call_id: (int) ($data['call_id'] ?? 0),
            video: (bool) ($data['video'] ?? false),
            reason: isset($data['reason']) ? Hydrator::object($data['reason'], \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason::class) : null,
            duration: isset($data['duration']) ? (int) $data['duration'] : null,
        );
    }
}
