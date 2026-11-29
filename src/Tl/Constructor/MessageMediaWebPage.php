<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Preview of webpage
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaWebPage.html
 *
 * @param Type\WebPage $webpage Webpage preview
 * @param bool $force_large_media If set, specifies that a large media preview should be used.
 * @param bool $force_small_media If set, specifies that a small media preview should be used.
 * @param bool $manual If set, indicates that the URL used for the webpage preview was specified
 *     manually using
 *     [inputMediaWebPage](https://docs.madelineproto.xyz/API_docs/constructors/inputMediaWebPage.html),
 *     and may not be related to any of the URLs specified in the message.
 * @param bool $safe If set, the webpage can be opened directly without user confirmation;
 *     otherwise, user confirmation is required, showing the exact URL that will be
 *     opened.
 */
final readonly class MessageMediaWebPage implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaWebPage';
    public const FLAG_TRUE = ['force_large_media', 'force_small_media', 'manual', 'safe'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WebPage $webpage,
        public bool $force_large_media = false,
        public bool $force_small_media = false,
        public bool $manual = false,
        public bool $safe = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            webpage: Hydrator::object($data['webpage'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WebPage::class),
            force_large_media: (bool) ($data['force_large_media'] ?? false),
            force_small_media: (bool) ($data['force_small_media'] ?? false),
            manual: (bool) ($data['manual'] ?? false),
            safe: (bool) ($data['safe'] ?? false),
        );
    }
}
