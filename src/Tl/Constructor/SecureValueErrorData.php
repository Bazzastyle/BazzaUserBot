<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an issue in one of the data fields that was provided by the user. The error is
 *     considered resolved when the field's value changes.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueErrorData.html
 *
 * @param Type\SecureValueType $type The section of the user's Telegram Passport which has the
 *     error, one of
 *     [secureValueTypePersonalDetails](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePersonalDetails.html),
 *     [secureValueTypePassport](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePassport.html),
 *     [secureValueTypeDriverLicense](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeDriverLicense.html),
 *     [secureValueTypeIdentityCard](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeIdentityCard.html),
 *     [secureValueTypeInternalPassport](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeInternalPassport.html),
 *     [secureValueTypeAddress](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeAddress.html)
 * @param string $data_hash Data hash
 * @param string $field Name of the data field which has the error
 * @param string $text Error message
 */
final readonly class SecureValueErrorData implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueError
{
    use ConstructorTrait;

    public const TL = 'secureValueErrorData';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public string $data_hash,
        public string $field,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            data_hash: (string) ($data['data_hash'] ?? ''),
            field: (string) ($data['field'] ?? ''),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
