<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes a temporary profile link.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/exportedContactToken.html
 *
 * @param string $url The [temporary profile
 *     link](https://core.telegram.org/api/links#temporary-profile-links).
 * @param int $expires Its expiration date
 */
final readonly class ExportedContactToken implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedContactToken
{
    use ConstructorTrait;

    public const TL = 'exportedContactToken';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $expires,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            expires: (int) ($data['expires'] ?? 0),
        );
    }
}
