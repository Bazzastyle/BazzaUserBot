<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Ephemeral;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * ephemeral.welcomeMessagesNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/ephemeral.welcomeMessagesNotModified.html
 */
final readonly class WelcomeMessagesNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Ephemeral\WelcomeMessages
{
    use ConstructorTrait;

    public const TL = 'ephemeral.welcomeMessagesNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
