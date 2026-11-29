<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of active (or active and hidden) stories has not changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.allStoriesNotModified.html
 *
 * @param string $state State to use to ask for updates
 * @param Type\StoriesStealthMode $stealth_mode Current [stealth
 *     mode](https://core.telegram.org/api/stories#stealth-mode)
 *     information
 */
final readonly class AllStoriesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\AllStories
{
    use ConstructorTrait;

    public const TL = 'stories.allStoriesNotModified';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $state,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode $stealth_mode,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            state: (string) ($data['state'] ?? ''),
            stealth_mode: Hydrator::object($data['stealth_mode'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode::class),
        );
    }
}
