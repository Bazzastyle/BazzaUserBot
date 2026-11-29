<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure value, for more info see the passport docs »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSecureValue.html
 *
 * @param Type\SecureValueType $type Secure [passport](https://core.telegram.org/passport) value
 *     type
 * @param Type\SecureData|null $data Encrypted [Telegram
 *     Passport](https://core.telegram.org/passport) element data
 * @param Type\InputSecureFile|null $front_side Encrypted
 *     [passport](https://core.telegram.org/passport) file
 *     with the front side of the document
 * @param Type\InputSecureFile|null $reverse_side Encrypted
 *     [passport](https://core.telegram.org/passport)
 *     file with the reverse side of the document
 * @param Type\InputSecureFile|null $selfie Encrypted [passport](https://core.telegram.org/passport)
 *     file with a selfie of the user holding the document
 * @param list<Type\InputSecureFile>|null $translation Array of encrypted
 *     [passport](https://core.telegram.org/passport)
 *     files with translated versions of the
 *     provided documents
 * @param list<Type\InputSecureFile>|null $files Array of encrypted
 *     [passport](https://core.telegram.org/passport)
 *     files with photos the of the documents
 * @param Type\SecurePlainData|null $plain_data Plaintext verified
 *     [passport](https://core.telegram.org/passport) data
 */
final readonly class InputSecureValue implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureValue
{
    use ConstructorTrait;

    public const TL = 'inputSecureValue';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType $type,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecureData $data = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile $front_side = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile $reverse_side = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile $selfie = null,
        public ?array $translation = null,
        public ?array $files = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SecurePlainData $plain_data = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::object($data['type'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
            data: isset($data['data']) ? Hydrator::object($data['data'], \Bazzastyle\BazzaUserBot\Tl\Type\SecureData::class) : null,
            front_side: isset($data['front_side']) ? Hydrator::object($data['front_side'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile::class) : null,
            reverse_side: isset($data['reverse_side']) ? Hydrator::object($data['reverse_side'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile::class) : null,
            selfie: isset($data['selfie']) ? Hydrator::object($data['selfie'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile::class) : null,
            translation: isset($data['translation']) ? Hydrator::list($data['translation'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile::class) : null,
            files: isset($data['files']) ? Hydrator::list($data['files'], \Bazzastyle\BazzaUserBot\Tl\Type\InputSecureFile::class) : null,
            plain_data: isset($data['plain_data']) ? Hydrator::object($data['plain_data'], \Bazzastyle\BazzaUserBot\Tl\Type\SecurePlainData::class) : null,
        );
    }
}
