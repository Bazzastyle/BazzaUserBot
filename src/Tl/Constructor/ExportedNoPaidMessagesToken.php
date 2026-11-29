<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * exportedNoPaidMessagesToken attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/exportedNoPaidMessagesToken.html
 *
 * @param string $token
 * @param string $url
 * @param int|null $expires
 */
final readonly class ExportedNoPaidMessagesToken implements \Bazzastyle\BazzaUserBot\Tl\Type\ExportedNoPaidMessagesToken
{
    use ConstructorTrait;

    public const TL = 'exportedNoPaidMessagesToken';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $token,
        public string $url,
        public ?int $expires = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            token: (string) ($data['token'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            expires: isset($data['expires']) ? (int) $data['expires'] : null,
        );
    }
}
