<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates that stories stealth mode was activated.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStoriesStealthMode.html
 *
 * @param Type\StoriesStealthMode $stealth_mode Information about the current [stealth
 *     mode](https://core.telegram.org/api/stories#stealth-mode)
 *     session.
 */
final readonly class UpdateStoriesStealthMode implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStoriesStealthMode';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode $stealth_mode,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stealth_mode: Hydrator::object($data['stealth_mode'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode::class),
        );
    }
}
