<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a sent verification code.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCode.html
 *
 * @param Type\Auth\SentCodeType $type Phone code type
 * @param string $phone_code_hash Phone code hash, to be stored and later re-used with
 *     [auth.signIn](https://docs.madelineproto.xyz/API_docs/methods/auth.signIn.html)
 * @param Type\Auth\CodeType|null $next_type Phone code type that will be sent next, if the phone
 *     code is not received within `timeout` seconds: to send
 *     it use
 *     [auth.resendCode](https://docs.madelineproto.xyz/API_docs/methods/auth.resendCode.html)
 * @param int|null $timeout Timeout for reception of the phone code
 */
final readonly class SentCode implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCode
{
    use ConstructorTrait;

    public const TL = 'auth.sentCode';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType $type,
        public string $phone_code_hash,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Auth\CodeType $next_type = null,
        public ?int $timeout = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType::class),
            phone_code_hash: (string) ($data['phone_code_hash'] ?? ''),
            next_type: isset($data['next_type']) ? Hydrator::object($data['next_type'], \Bazzastyle\BazzaUserBot\Tl\Type\Auth\CodeType::class) : null,
            timeout: isset($data['timeout']) ? (int) $data['timeout'] : null,
        );
    }
}
