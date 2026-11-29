<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new session logged into the current user's account through an unknown device.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNewAuthorization.html
 *
 * @param int $hash [Hash used for caching, for more info click
 *     here](https://core.telegram.org/api/offsets#hash-generation)
 * @param bool $unconfirmed Whether the session is [unconfirmed, see here
 *     »](https://core.telegram.org/api/auth#confirming-login) for more info.
 * @param int|null $date Authorization date
 * @param string|null $device Name of device, for example *Android*
 * @param string|null $location Location, for example *USA, NY (IP=1.2.3.4)*
 */
final readonly class UpdateNewAuthorization implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNewAuthorization';
    public const FLAG_TRUE = ['unconfirmed'];

    public function __construct(
        public int $hash,
        public bool $unconfirmed = false,
        public ?int $date = null,
        public ?string $device = null,
        public ?string $location = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            unconfirmed: (bool) ($data['unconfirmed'] ?? false),
            date: isset($data['date']) ? (int) $data['date'] : null,
            device: isset($data['device']) ? (string) $data['device'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
        );
    }
}
