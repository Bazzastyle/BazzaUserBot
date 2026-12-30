<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.simBindChallenge attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.simBindChallenge.html
 *
 * @param string $token
 * @param int $expires
 * @param list<string> $numbers
 */
final readonly class SimBindChallenge implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\SimBindChallenge
{
    use ConstructorTrait;

    public const TL = 'account.simBindChallenge';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $token,
        public int $expires,
        public array $numbers,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            token: (string) ($data['token'] ?? ''),
            expires: (int) ($data['expires'] ?? 0),
            numbers: (array) Hydrator::deep($data['numbers'] ?? []),
        );
    }
}
