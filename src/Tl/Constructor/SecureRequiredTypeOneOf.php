<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * One of
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureRequiredTypeOneOf.html
 *
 * @param list<Type\SecureRequiredType> $types Secure required value types
 */
final readonly class SecureRequiredTypeOneOf implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureRequiredType
{
    use ConstructorTrait;

    public const TL = 'secureRequiredTypeOneOf';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $types,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            types: Hydrator::list($data['types'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SecureRequiredType::class),
        );
    }
}
