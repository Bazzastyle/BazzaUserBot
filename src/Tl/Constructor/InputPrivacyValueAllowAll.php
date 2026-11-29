<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Allow all users
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyValueAllowAll.html
 */
final readonly class InputPrivacyValueAllowAll implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyRule
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyValueAllowAll';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
