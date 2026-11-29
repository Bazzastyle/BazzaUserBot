<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * auth.passkeyLoginOptions attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.passkeyLoginOptions.html
 *
 * @param Type\DataJSON $options
 */
final readonly class PasskeyLoginOptions implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\PasskeyLoginOptions
{
    use ConstructorTrait;

    public const TL = 'auth.passkeyLoginOptions';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $options,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            options: Hydrator::object($data['options'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
