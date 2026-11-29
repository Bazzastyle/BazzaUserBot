<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputRichFilePhoto attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputRichFilePhoto.html
 *
 * @param string $id
 * @param Type\InputPhoto $photo
 */
final readonly class InputRichFilePhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputRichFile
{
    use ConstructorTrait;

    public const TL = 'inputRichFilePhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $photo,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class),
        );
    }
}
