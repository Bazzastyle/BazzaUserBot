<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Phone number to use in telegram passport: it must be verified, first ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/securePlainPhone.html
 *
 * @param string $phone Phone number
 */
final readonly class SecurePlainPhone implements \Bazzastyle\BazzaUserBot\Tl\Type\SecurePlainData
{
    use ConstructorTrait;

    public const TL = 'securePlainPhone';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone: (string) ($data['phone'] ?? ''),
        );
    }
}
