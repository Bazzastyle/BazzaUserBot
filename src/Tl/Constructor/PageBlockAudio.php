<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Audio
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockAudio.html
 *
 * @param int $audio_id Audio ID (to be fetched from the container
 *     [page](https://docs.madelineproto.xyz/API_docs/constructors/page.html)
 *     constructor
 * @param Type\PageCaption $caption Audio caption
 */
final readonly class PageBlockAudio implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockAudio';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $audio_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            audio_id: (int) ($data['audio_id'] ?? 0),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
        );
    }
}
