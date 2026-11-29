<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contact status: online / offline.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contactStatus.html
 *
 * @param int $user_id User identifier
 * @param Type\UserStatus $status Online status
 */
final readonly class ContactStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\ContactStatus
{
    use ConstructorTrait;

    public const TL = 'contactStatus';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus $status,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            status: Hydrator::object($data['status'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus::class),
        );
    }
}
