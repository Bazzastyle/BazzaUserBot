<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains information about a direct link Mini App.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botApp.html
 *
 * @param int $id bot mini app ID
 * @param int $access_hash bot mini app access hash
 * @param string $short_name bot mini app short name, used to generate [Direct Mini App deep
 *     links](https://core.telegram.org/api/links#direct-mini-app-links).
 * @param string $title bot mini app title.
 * @param string $description bot mini app description.
 * @param Type\Photo $photo bot mini app photo.
 * @param int $hash Hash to pass to
 *     [messages.getBotApp](https://docs.madelineproto.xyz/API_docs/methods/messages.getBotApp.html),
 *     to avoid refetching bot app info if it hasn't changed.
 * @param Type\Document|null $document bot mini app animation.
 */
final readonly class BotApp implements \Bazzastyle\BazzaUserBot\Tl\Type\BotApp
{
    use ConstructorTrait;

    public const TL = 'botApp';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $short_name,
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo,
        public int $hash,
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
            hash: (int) ($data['hash'] ?? 0),
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
