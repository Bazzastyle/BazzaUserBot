<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Webpage preview of a Telegram story
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageAttributeStory.html
 *
 * @param Type\Peer $peer Peer that posted the story
 * @param int $id [Story ID](https://core.telegram.org/api/stories#watching-stories)
 * @param Type\StoryItem|null $story May contain the story, if not the story should be fetched when
 *     and if needed using
 *     [stories.getStoriesByID](https://docs.madelineproto.xyz/API_docs/methods/stories.getStoriesByID.html)
 *     with the above `id` and `peer`.
 */
final readonly class WebPageAttributeStory implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute
{
    use ConstructorTrait;

    public const TL = 'webPageAttributeStory';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $id,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StoryItem $story = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            id: (int) ($data['id'] ?? 0),
            story: isset($data['story']) ? Hydrator::object($data['story'], \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class) : null,
        );
    }
}
