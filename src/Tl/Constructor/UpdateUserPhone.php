<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A user's phone number was changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateUserPhone.html
 *
 * @param int $user_id User ID
 * @param string $phone New phone number
 */
final readonly class UpdateUserPhone implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateUserPhone';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public string $phone,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            phone: (string) ($data['phone'] ?? ''),
        );
    }
}
