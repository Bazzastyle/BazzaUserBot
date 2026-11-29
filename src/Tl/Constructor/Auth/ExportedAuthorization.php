<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Data for copying of authorization between data centers.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.exportedAuthorization.html
 *
 * @param int $id current user identifier
 * @param string $bytes authorizes key
 */
final readonly class ExportedAuthorization implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\ExportedAuthorization
{
    use ConstructorTrait;

    public const TL = 'auth.exportedAuthorization';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
