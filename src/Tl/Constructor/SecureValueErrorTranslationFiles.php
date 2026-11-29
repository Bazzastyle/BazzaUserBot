<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an issue with the translated version of a document. The error is considered resolved
 *     when a file with the document translation changes.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/secureValueErrorTranslationFiles.html
 *
 * @param Type\SecureValueType $type One of
 *     [secureValueTypePersonalDetails](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePersonalDetails.html),
 *     [secureValueTypePassport](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePassport.html),
 *     [secureValueTypeDriverLicense](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeDriverLicense.html),
 *     [secureValueTypeIdentityCard](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeIdentityCard.html),
 *     [secureValueTypeInternalPassport](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeInternalPassport.html),
 *     [secureValueTypeUtilityBill](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeUtilityBill.html),
 *     [secureValueTypeBankStatement](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeBankStatement.html),
 *     [secureValueTypeRentalAgreement](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeRentalAgreement.html),
 *     [secureValueTypePassportRegistration](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypePassportRegistration.html),
 *     [secureValueTypeTemporaryRegistration](https://docs.madelineproto.xyz/API_docs/constructors/secureValueTypeTemporaryRegistration.html)
 * @param list<string> $file_hash Hash
 * @param string $text Error message
 */
final readonly class SecureValueErrorTranslationFiles implements \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueError
{
    use ConstructorTrait;

    public const TL = 'secureValueErrorTranslationFiles';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public array $file_hash,
        public string $text,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            file_hash: (array) Hydrator::deep($data['file_hash'] ?? []),
            text: (string) ($data['text'] ?? ''),
        );
    }
}
