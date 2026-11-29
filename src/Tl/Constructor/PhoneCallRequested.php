<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Requested phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallRequested.html
 *
 * @param int $id Phone call ID
 * @param int $access_hash Access hash
 * @param int $date When was the phone call created
 * @param int $admin_id ID of the creator of the phone call
 * @param int $participant_id ID of the other participant of the phone call
 * @param string $g_a_hash [Parameter for key
 *     exchange](https://core.telegram.org/api/end-to-end/voice-calls)
 * @param Type\PhoneCallProtocol $protocol Call protocol info to be passed to libtgvoip
 * @param bool $video Whether this is a video call
 */
final readonly class PhoneCallRequested implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phoneCallRequested';
    public const FLAG_TRUE = ['video'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
        public string $g_a_hash,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol $protocol,
        public bool $video = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            admin_id: (int) ($data['admin_id'] ?? 0),
            participant_id: (int) ($data['participant_id'] ?? 0),
            g_a_hash: (string) ($data['g_a_hash'] ?? ''),
            protocol: Hydrator::object($data['protocol'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol::class),
            video: (bool) ($data['video'] ?? false),
        );
    }
}
