<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Photos;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Photo with auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photos.photo.html
 *
 * @param Type\Photo $photo Photo
 * @param list<Type\User> $users Users
 */
final readonly class Photo implements \Bazzastyle\BazzaUserBot\Tl\Type\Photos\Photo
{
    use ConstructorTrait;

    public const TL = 'photos.photo';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
