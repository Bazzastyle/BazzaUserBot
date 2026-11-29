<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates a discarded phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallDiscarded.html
 *
 * @param int $id Call ID
 * @param bool $need_rating Whether the server required the user to
 *     [rate](https://docs.madelineproto.xyz/API_docs/methods/phone.setCallRating.html)
 *     the call
 * @param bool $need_debug Whether the server required the client to
 *     [send](https://docs.madelineproto.xyz/API_docs/methods/phone.saveCallDebug.html)
 *     the libtgvoip call debug data
 * @param bool $video Whether the call was a video call
 * @param Type\PhoneCallDiscardReason|null $reason Why was the phone call discarded
 * @param int|null $duration Duration of the phone call in seconds
 */
final readonly class PhoneCallDiscarded implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phoneCallDiscarded';
    public const FLAG_TRUE = ['need_rating', 'need_debug', 'video'];

    public function __construct(
        public int $id,
        public bool $need_rating = false,
        public bool $need_debug = false,
        public bool $video = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason $reason = null,
        public ?int $duration = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            need_rating: (bool) ($data['need_rating'] ?? false),
            need_debug: (bool) ($data['need_debug'] ?? false),
            video: (bool) ($data['video'] ?? false),
            reason: isset($data['reason']) ? Hydrator::object($data['reason'], \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallDiscardReason::class) : null,
            duration: isset($data['duration']) ? (int) $data['duration'] : null,
        );
    }
}
