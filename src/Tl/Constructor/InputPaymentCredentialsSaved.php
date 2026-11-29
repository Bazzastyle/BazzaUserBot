<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Saved payment credentials
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPaymentCredentialsSaved.html
 *
 * @param string $id Credential ID
 * @param string $tmp_password Temporary password
 */
final readonly class InputPaymentCredentialsSaved implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPaymentCredentials
{
    use ConstructorTrait;

    public const TL = 'inputPaymentCredentialsSaved';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public string $tmp_password,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            tmp_password: (string) ($data['tmp_password'] ?? ''),
        );
    }
}
