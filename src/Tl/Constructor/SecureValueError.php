<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure value error
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueError.html
 *
 * @param Type\SecureValueType $type Type of element which has the issue
 * @param string $hash Hash
 * @param string $text Error message
 */
final readonly class SecureValueError implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueError
{
    use ConstructorTrait;

    public const TL = 'secureValueError';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public string $hash,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            hash: (string) ($data['hash'] ?? ''),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
