<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The available chat themes were not modified
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.chatThemesNotModified.html
 */
final readonly class ChatThemesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ChatThemes
{
    use ConstructorTrait;

    public const TL = 'account.chatThemesNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
