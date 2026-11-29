<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about the original poster of a reposted story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyFwdHeader.html
 *
 * @param bool $modified Whether the story media was modified before reposting it (for example by
 *     overlaying a round video with a reaction).
 * @param Type\Peer|null $from Peer that originally posted the story; will be empty for stories
 *     forwarded from a user with forwards privacy enabled, in which case
 *     `from_name` will be set, instead.
 * @param string|null $from_name Will be set for stories forwarded from a user with forwards privacy
 *     enabled, in which case `from` will also be empty.
 * @param int|null $story_id , contains the story ID
 */
final readonly class StoryFwdHeader implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryFwdHeader
{
    use ConstructorTrait;

    public const TL = 'storyFwdHeader';
    public const FLAG_TRUE = ['modified'];

    public function __construct(
        public bool $modified = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from = null,
        public ?string $from_name = null,
        public ?int $story_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            modified: (bool) ($data['modified'] ?? false),
            from: isset($data['from']) ? Hydrator::object($data['from'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            from_name: isset($data['from_name']) ? (string) $data['from_name'] : null,
            story_id: isset($data['story_id']) ? (int) $data['story_id'] : null,
        );
    }
}
