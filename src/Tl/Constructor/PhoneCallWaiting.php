<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incoming phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCallWaiting.html
 *
 * @param int $id Call ID
 * @param int $access_hash Access hash
 * @param int $date Date
 * @param int $admin_id Admin ID
 * @param int $participant_id Participant ID
 * @param Type\PhoneCallProtocol $protocol Phone call protocol info
 * @param bool $video Is this a video call
 * @param int|null $receive_date When was the phone call received
 */
final readonly class PhoneCallWaiting implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phoneCallWaiting';
    public const FLAG_TRUE = ['video'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol $protocol,
        public bool $video = false,
        public ?int $receive_date = null,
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
            protocol: Hydrator::object($data['protocol'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol::class),
            video: (bool) ($data['video'] ?? false),
            receive_date: isset($data['receive_date']) ? (int) $data['receive_date'] : null,
        );
    }
}
