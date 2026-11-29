<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An update is available for the application.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.appUpdate.html
 *
 * @param int $id Update ID
 * @param string $version New version name
 * @param string $text Text description of the update
 * @param list<Type\MessageEntity> $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param bool $can_not_skip Unskippable, the new info must be shown to the user (with a popup or
 *     something else)
 * @param Type\Document|null $document Application binary
 * @param string|null $url Application download URL
 * @param Type\Document|null $sticker Associated sticker
 */
final readonly class AppUpdate implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\AppUpdate
{
    use ConstructorTrait;

    public const TL = 'help.appUpdate';
    public const FLAG_TRUE = ['can_not_skip'];

    public function __construct(
        public int $id,
        public string $version,
        public string $text,
        public array $entities,
        public bool $can_not_skip = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $document = null,
        public ?string $url = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $sticker = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            version: (string) ($data['version'] ?? ''),
            text: (string) ($data['text'] ?? ''),
            entities: Hydrator::list($data['entities'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class),
            can_not_skip: (bool) ($data['can_not_skip'] ?? false),
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            sticker: isset($data['sticker']) ? Hydrator::object($data['sticker'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
