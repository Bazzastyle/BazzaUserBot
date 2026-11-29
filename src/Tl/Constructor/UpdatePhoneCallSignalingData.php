<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incoming phone call signaling payload
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePhoneCallSignalingData.html
 *
 * @param int $phone_call_id Phone call ID
 * @param string $data Signaling payload
 */
final readonly class UpdatePhoneCallSignalingData implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePhoneCallSignalingData';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $phone_call_id,
        public string $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_call_id: (int) ($data['phone_call_id'] ?? 0),
            data: (string) ($data['data'] ?? ''),
        );
    }
}
