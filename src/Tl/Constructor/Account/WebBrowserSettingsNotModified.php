<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.webBrowserSettingsNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.webBrowserSettingsNotModified.html
 */
final readonly class WebBrowserSettingsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\WebBrowserSettings
{
    use ConstructorTrait;

    public const TL = 'account.webBrowserSettingsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
