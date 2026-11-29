<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Bots;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about Main Mini App previews, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bots.previewInfo.html
 *
 * @param list<Type\BotPreviewMedia> $media All preview medias for the language code passed to
 *     [bots.getPreviewInfo](https://docs.madelineproto.xyz/API_docs/methods/bots.getPreviewInfo.html).
 * @param list<string> $lang_codes All available language codes for which preview medias were
 *     uploaded (regardless of the language code passed to
 *     [bots.getPreviewInfo](https://docs.madelineproto.xyz/API_docs/methods/bots.getPreviewInfo.html)).
 */
final readonly class PreviewInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Bots\PreviewInfo
{
    use ConstructorTrait;

    public const TL = 'bots.previewInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $media,
        public array $lang_codes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            media: Hydrator::list($data['media'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BotPreviewMedia::class),
            lang_codes: (array) Hydrator::deep($data['lang_codes'] ?? []),
        );
    }
}
