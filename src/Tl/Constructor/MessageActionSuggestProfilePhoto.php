<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new profile picture was suggested using photos.uploadContactProfilePhoto.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSuggestProfilePhoto.html
 *
 * @param Type\Photo $photo The photo that the user suggested we set as profile picture.
 */
final readonly class MessageActionSuggestProfilePhoto implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSuggestProfilePhoto';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
        );
    }
}
