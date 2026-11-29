<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The next time, the authentication code is to be delivered via an outgoing phone call.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.codeTypeCall.html
 */
final readonly class CodeTypeCall implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\CodeType
{
    use ConstructorTrait;

    public const TL = 'auth.codeTypeCall';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
