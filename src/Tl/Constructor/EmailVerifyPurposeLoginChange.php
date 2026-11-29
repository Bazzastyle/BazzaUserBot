<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Email verification purpose: change login email
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emailVerifyPurposeLoginChange.html
 */
final readonly class EmailVerifyPurposeLoginChange implements \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerifyPurpose
{
    use ConstructorTrait;

    public const TL = 'emailVerifyPurposeLoginChange';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
