<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An authentication code should be delivered via SMS after Firebase attestation, as described in
 *     the auth documentation ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeFirebaseSms.html
 *
 * @param int $length Length of the code that will be delivered.
 * @param string|null $nonce On Android, the nonce to be used as described in the [auth
 *     documentation »](https://core.telegram.org/api/auth)
 * @param int|null $play_integrity_project_id Google Play Integrity project ID
 * @param string|null $play_integrity_nonce Play Integrity API nonce
 * @param string|null $receipt On iOS, must be compared with the `receipt` extracted from the
 *     received push notification.
 * @param int|null $push_timeout On iOS: if a push notification with the `ios_push_secret` isn't
 *     received within `push_timeout` seconds, the `next_type`
 *     authentication method must be used, with
 *     [auth.resendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.resendCode.html).
 */
final readonly class SentCodeTypeFirebaseSms implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeFirebaseSms';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $length,
        public ?string $nonce = null,
        public ?int $play_integrity_project_id = null,
        public ?string $play_integrity_nonce = null,
        public ?string $receipt = null,
        public ?int $push_timeout = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            length: (int) ($data['length'] ?? 0),
            nonce: isset($data['nonce']) ? (string) $data['nonce'] : null,
            play_integrity_project_id: isset($data['play_integrity_project_id']) ? (int) $data['play_integrity_project_id'] : null,
            play_integrity_nonce: isset($data['play_integrity_nonce']) ? (string) $data['play_integrity_nonce'] : null,
            receipt: isset($data['receipt']) ? (string) $data['receipt'] : null,
            push_timeout: isset($data['push_timeout']) ? (int) $data['push_timeout'] : null,
        );
    }
}
