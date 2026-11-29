<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Location of a remote HTTP(s) file
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWebFileLocation.html
 *
 * @param string $url HTTP URL of file
 * @param int $access_hash Access hash
 */
final readonly class InputWebFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWebFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputWebFileLocation';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
