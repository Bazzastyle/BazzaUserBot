<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user successfully authorized using future auth tokens
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeSuccess.html
 *
 * @param Type\Auth\Authorization $authorization Authorization info
 */
final readonly class SentCodeSuccess implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeSuccess';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization $authorization,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            authorization: Hydrator::object($data['authorization'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Auth\Authorization::class),
        );
    }
}
