<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A photo
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockPhoto.html
 *
 * @param int $photo_id Photo ID
 * @param Type\PageCaption $caption Caption
 * @param bool $spoiler
 * @param string|null $url HTTP URL of page the photo leads to when clicked
 * @param int|null $webpage_id ID of preview of the page the photo leads to when clicked
 */
final readonly class PageBlockPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockPhoto';
    public const FLAG_TRUE = ['spoiler'];

    public function __construct(
        public int $photo_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
        public bool $spoiler = false,
        public ?string $url = null,
        public ?int $webpage_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo_id: (int) ($data['photo_id'] ?? 0),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
            spoiler: (bool) ($data['spoiler'] ?? false),
            url: isset($data['url']) ? (string) $data['url'] : null,
            webpage_id: isset($data['webpage_id']) ? (int) $data['webpage_id'] : null,
        );
    }
}
