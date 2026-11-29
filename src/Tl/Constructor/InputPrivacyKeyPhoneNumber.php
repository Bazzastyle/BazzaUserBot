<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Whether people will be able to see your phone number
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyKeyPhoneNumber.html
 */
final readonly class InputPrivacyKeyPhoneNumber implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyKey
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyKeyPhoneNumber';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
