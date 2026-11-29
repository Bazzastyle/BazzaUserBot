<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The next time, the authentication code will be delivered via fragment.com
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.codeTypeFragmentSms.html
 */
final readonly class CodeTypeFragmentSms implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\CodeType
{
    use ConstructorTrait;

    public const TL = 'auth.codeTypeFragmentSms';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
