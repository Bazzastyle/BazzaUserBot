<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Smsjobs;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Status
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/smsjobs.status.html
 *
 * @param int $recent_sent Recently sent
 * @param int $recent_since Since
 * @param int $recent_remains Remaining
 * @param int $total_sent Total sent
 * @param int $total_since Total since
 * @param string $terms_url Terms of service URL
 * @param bool $allow_international Allow international numbers
 * @param string|null $last_gift_slug Last gift deep link
 */
final readonly class Status implements \Bazzastyle\BazzaUserBot\Tl\Type\Smsjobs\Status
{
    use ConstructorTrait;

    public const TL = 'smsjobs.status';
    public const FLAG_TRUE = ['allow_international'];

    public function __construct(
        public int $recent_sent,
        public int $recent_since,
        public int $recent_remains,
        public int $total_sent,
        public int $total_since,
        public string $terms_url,
        public bool $allow_international = false,
        public ?string $last_gift_slug = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            recent_sent: (int) ($data['recent_sent'] ?? 0),
            recent_since: (int) ($data['recent_since'] ?? 0),
            recent_remains: (int) ($data['recent_remains'] ?? 0),
            total_sent: (int) ($data['total_sent'] ?? 0),
            total_since: (int) ($data['total_since'] ?? 0),
            terms_url: (string) ($data['terms_url'] ?? ''),
            allow_international: (bool) ($data['allow_international'] ?? false),
            last_gift_slug: isset($data['last_gift_slug']) ? (string) $data['last_gift_slug'] : null,
        );
    }
}
