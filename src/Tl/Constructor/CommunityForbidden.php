<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * communityForbidden attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/communityForbidden.html
 *
 * @param int $id
 * @param string $title
 * @param int|null $access_hash
 */
final readonly class CommunityForbidden implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'communityForbidden';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public string $title,
        public ?int $access_hash = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            access_hash: isset($data['access_hash']) ? (int) $data['access_hash'] : null,
        );
    }
}
