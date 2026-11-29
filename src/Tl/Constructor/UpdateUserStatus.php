<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contact status update.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateUserStatus.html
 *
 * @param int $user_id User identifier
 * @param Type\UserStatus $status New status
 */
final readonly class UpdateUserStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateUserStatus';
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
