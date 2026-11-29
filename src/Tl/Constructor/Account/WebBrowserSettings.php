<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.webBrowserSettings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.webBrowserSettings.html
 *
 * @param list<Type\WebDomainException> $external_exceptions
 * @param list<Type\WebDomainException> $inapp_exceptions
 * @param int $hash
 * @param bool $open_external_browser
 * @param bool $display_close_button
 */
final readonly class WebBrowserSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings
{
    use ConstructorTrait;

    public const TL = 'account.webBrowserSettings';
    public const FLAG_TRUE = ['open_external_browser', 'display_close_button'];

    public function __construct(
        public array $external_exceptions,
        public array $inapp_exceptions,
        public int $hash,
        public bool $open_external_browser = false,
        public bool $display_close_button = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            external_exceptions: Hydrator::list($data['external_exceptions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\WebDomainException::class),
            inapp_exceptions: Hydrator::list($data['inapp_exceptions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\WebDomainException::class),
            hash: (int) ($data['hash'] ?? 0),
            open_external_browser: (bool) ($data['open_external_browser'] ?? false),
            display_close_button: (bool) ($data['display_close_button'] ?? false),
        );
    }
}
