<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Verify an email for use in telegram passport
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emailVerifyPurposePassport.html
 */
final readonly class EmailVerifyPurposePassport implements \Bazzastyle\BazzaUserBot\Tl\Type\EmailVerifyPurpose
{
    use ConstructorTrait;

    public const TL = 'emailVerifyPurposePassport';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
