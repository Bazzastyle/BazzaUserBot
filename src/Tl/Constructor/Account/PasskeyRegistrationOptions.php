<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * account.passkeyRegistrationOptions attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.passkeyRegistrationOptions.html
 *
 * @param Type\DataJSON $options
 */
final readonly class PasskeyRegistrationOptions implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\PasskeyRegistrationOptions
{
    use ConstructorTrait;

    public const TL = 'account.passkeyRegistrationOptions';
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
