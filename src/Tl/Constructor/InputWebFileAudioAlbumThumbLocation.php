<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to download an album cover for any music file using upload.getWebFile, see the webfile docs
 *     for more info ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWebFileAudioAlbumThumbLocation.html
 *
 * @param bool $small Used to return a thumbnail with `100x100` resolution (instead of the default
 *     `600x600`)
 * @param Type\InputDocument|null $document The audio file in question: must NOT be provided in
 *     secret chats, provide the `title` and `performer` fields
 *     instead.
 * @param string|null $title Song title: should only be used in secret chats, in normal chats
 *     provide `document` instead, as it has more lax rate limits.
 * @param string|null $performer Song performer: should only be used in secret chats, in normal
 *     chats provide `document` instead, as it has more lax rate limits.
 */
final readonly class InputWebFileAudioAlbumThumbLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWebFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputWebFileAudioAlbumThumbLocation';
    public const FLAG_TRUE = ['small'];

    public function __construct(
        public bool $small = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $document = null,
        public ?string $title = null,
        public ?string $performer = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            small: (bool) ($data['small'] ?? false),
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class) : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            performer: isset($data['performer']) ? (string) $data['performer'] : null,
        );
    }
}
