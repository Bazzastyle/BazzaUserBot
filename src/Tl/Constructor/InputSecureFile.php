<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Pre-uploaded passport file, for more info see the passport docs »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSecureFile.html
 *
 * @param int $id Secure file ID
 * @param int $access_hash Secure file access hash
 */
final readonly class InputSecureFile implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile
{
    use ConstructorTrait;

    public const TL = 'inputSecureFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
