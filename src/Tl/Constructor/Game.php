<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates an already sent game
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/game.html
 *
 * @param int $id ID of the game
 * @param int $access_hash Access hash of the game
 * @param string $short_name Short name for the game
 * @param string $title Title of the game
 * @param string $description Game description
 * @param Type\Photo $photo Game preview
 * @param Type\Document|null $document Optional attached document
 */
final readonly class Game implements \Bazzastyle\BazzaUserBot\Tl\Type\Game
{
    use ConstructorTrait;

    public const TL = 'game';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $short_name,
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $document = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            short_name: (string) ($data['short_name'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
