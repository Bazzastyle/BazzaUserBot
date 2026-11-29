<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateWebBrowserSettings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWebBrowserSettings.html
 *
 * @param bool $open_external_browser
 * @param bool $display_close_button
 */
final readonly class UpdateWebBrowserSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWebBrowserSettings';
    public const FLAG_TRUE = ['open_external_browser', 'display_close_button'];

    public function __construct(
        public bool $open_external_browser = false,
        public bool $display_close_button = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            open_external_browser: (bool) ($data['open_external_browser'] ?? false),
            display_close_button: (bool) ($data['display_close_button'] ?? false),
        );
    }
}
