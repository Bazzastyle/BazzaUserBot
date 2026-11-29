<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Existing photo to be set as a chat profile photo.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputChatPhoto.html
 *
 * @param Type\InputPhoto $id Existing photo
 */
final readonly class InputChatPhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\InputChatPhoto
{
    use ConstructorTrait;

    public const TL = 'inputChatPhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::object($data['id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class),
        );
    }
}
