<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether the user accepts voice messages
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/privacyKeyVoiceMessages.html
 */
final readonly class PrivacyKeyVoiceMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\PrivacyKey
{
    use ConstructorTrait;

    public const TL = 'privacyKeyVoiceMessages';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
