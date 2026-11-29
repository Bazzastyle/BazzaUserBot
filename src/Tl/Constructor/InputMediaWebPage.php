<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Specifies options that will be used to generate the link preview for the caption, or even a
 *     standalone link preview without an attached message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaWebPage.html
 *
 * @param string $url The URL to use for the link preview.
 * @param bool $force_large_media If set, specifies that a large media preview should be used.
 * @param bool $force_small_media If set, specifies that a small media preview should be used.
 * @param bool $optional If **not** set, a `WEBPAGE_NOT_FOUND` RPC error will be emitted if a
 *     webpage preview cannot be generated for the specified `url`; otherwise, no
 *     error will be emitted (unless the provided message is also empty, in which
 *     case a `MESSAGE_EMPTY` will be emitted, instead).
 */
final readonly class InputMediaWebPage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaWebPage';
    public const FLAG_TRUE = ['force_large_media', 'force_small_media', 'optional'];

    public function __construct(
        public string $url,
        public bool $force_large_media = false,
        public bool $force_small_media = false,
        public bool $optional = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            force_large_media: (bool) ($data['force_large_media'] ?? false),
            force_small_media: (bool) ($data['force_small_media'] ?? false),
            optional: (bool) ($data['optional'] ?? false),
        );
    }
}
