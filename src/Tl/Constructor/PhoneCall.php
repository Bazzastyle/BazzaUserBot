<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Phone call
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phoneCall.html
 *
 * @param int $id Call ID
 * @param int $access_hash Access hash
 * @param int $date Date of creation of the call
 * @param int $admin_id User ID of the creator of the call
 * @param int $participant_id User ID of the other participant in the call
 * @param string $g_a_or_b [Parameter for key
 *     exchange](https://core.telegram.org/api/end-to-end/voice-calls)
 * @param int $key_fingerprint [Key
 *     fingerprint](https://core.telegram.org/api/end-to-end/voice-calls)
 * @param Type\PhoneCallProtocol $protocol Call protocol info to be passed to libtgvoip
 * @param list<Type\PhoneConnection> $connections List of endpoints the user can connect to exchange
 *     call data
 * @param int $start_date When was the call actually started
 * @param bool $p2p_allowed Whether P2P connection to the other peer is allowed
 * @param bool $video Whether this is a video call
 * @param bool $conference_supported If set, the other party supports upgrading of the call to a
 *     [conference
 *     call](https://core.telegram.org/api/end-to-end/group-calls).
 * @param Type\DataJSON|null $custom_parameters Custom JSON-encoded call parameters to be passed to
 *     tgcalls.
 */
final readonly class PhoneCall implements \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCall
{
    use ConstructorTrait;

    public const TL = 'phoneCall';
    public const FLAG_TRUE = ['p2p_allowed', 'video', 'conference_supported'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public int $date,
        public int $admin_id,
        public int $participant_id,
        public string $g_a_or_b,
        public int $key_fingerprint,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol $protocol,
        public array $connections,
        public int $start_date,
        public bool $p2p_allowed = false,
        public bool $video = false,
        public bool $conference_supported = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $custom_parameters = null,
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
            g_a_or_b: (string) ($data['g_a_or_b'] ?? ''),
            key_fingerprint: (int) ($data['key_fingerprint'] ?? 0),
            protocol: Hydrator::object($data['protocol'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PhoneCallProtocol::class),
            connections: Hydrator::list($data['connections'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PhoneConnection::class),
            start_date: (int) ($data['start_date'] ?? 0),
            p2p_allowed: (bool) ($data['p2p_allowed'] ?? false),
            video: (bool) ($data['video'] ?? false),
            conference_supported: (bool) ($data['conference_supported'] ?? false),
            custom_parameters: isset($data['custom_parameters']) ? Hydrator::object($data['custom_parameters'], \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class) : null,
        );
    }
}
