<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Credit card info URL provided by the bank
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bankCardOpenUrl.html
 *
 * @param string $url Info URL
 * @param string $name Bank name
 */
final readonly class BankCardOpenUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\BankCardOpenUrl
{
    use ConstructorTrait;

    public const TL = 'bankCardOpenUrl';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public string $name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            name: (string) ($data['name'] ?? ''),
        );
    }
}
