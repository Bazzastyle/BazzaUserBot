<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An accepted phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallAccepted.html
 *
 * @param int $id ID of accepted phone call
 * @param int $access_hash Access hash of phone call
 * @param int $date When was the call accepted
 * @param int $admin_id ID of the call creator
 * @param int $participant_id ID of the other user in the call
 * @param string $g_b B parameter for [secure E2E phone call key
 *     exchange](https://core.telegram.org/api/end-to-end/voice-calls)
 * @param Type\PhoneCallProtocol $protocol Protocol to use for phone call
 * @param bool $video Whether this is a video call
 */
final readonly class PhoneCallAccepted implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phoneCallAccepted';
    public const FLAG_TRUE = ['video'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
        public string $g_b,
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
            g_b: (string) ($data['g_b'] ?? ''),
            protocol: Hydrator::object($data['protocol'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol::class),
            video: (bool) ($data['video'] ?? false),
        );
    }
}
