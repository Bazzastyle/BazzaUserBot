<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Folder
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/folder.html
 *
 * @param int $id Folder ID
 * @param string $title Folder title
 * @param bool $autofill_new_broadcasts Automatically add new channels to this folder
 * @param bool $autofill_public_groups Automatically add joined new public supergroups to this
 *     folder
 * @param bool $autofill_new_correspondents Automatically add new private chats to this folder
 * @param Type\ChatPhoto|null $photo Folder picture
 */
final readonly class Folder implements \Bazzastyle\BazzaUserBot\Tl\Type\Folder
{
    use ConstructorTrait;

    public const TL = 'folder';
    public const FLAG_TRUE = ['autofill_new_broadcasts', 'autofill_public_groups', 'autofill_new_correspondents'];

    public function __construct(
        public int $id,
        public string $title,
        public bool $autofill_new_broadcasts = false,
        public bool $autofill_public_groups = false,
        public bool $autofill_new_correspondents = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto $photo = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            autofill_new_broadcasts: (bool) ($data['autofill_new_broadcasts'] ?? false),
            autofill_public_groups: (bool) ($data['autofill_public_groups'] ?? false),
            autofill_new_correspondents: (bool) ($data['autofill_new_correspondents'] ?? false),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto::class) : null,
        );
    }
}
