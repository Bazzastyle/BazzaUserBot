<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about the current stealth mode session.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storiesStealthMode.html
 *
 * @param int|null $active_until_date The date up to which stealth mode will be active.
 * @param int|null $cooldown_until_date The date starting from which the user will be allowed to
 *     re-enable stealth mode again.
 */
final readonly class StoriesStealthMode implements \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode
{
    use ConstructorTrait;

    public const TL = 'storiesStealthMode';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $active_until_date = null,
        public ?int $cooldown_until_date = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            active_until_date: isset($data['active_until_date']) ? (int) $data['active_until_date'] : null,
            cooldown_until_date: isset($data['cooldown_until_date']) ? (int) $data['cooldown_until_date'] : null,
        );
    }
}
