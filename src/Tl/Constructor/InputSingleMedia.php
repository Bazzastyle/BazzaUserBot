<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A single media in an album or grouped media sent with messages.sendMultiMedia.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSingleMedia.html
 *
 * @param Type\InputMedia $media The media
 * @param int $random_id
 * @param string $message A caption for the media
 * @param list<Type\MessageEntity>|null $entities Message
 *     [entities](https://core.telegram.org/api/entities)
 *     for styled text
 */
final readonly class InputSingleMedia implements \Bazzastyle\BazzaUserBot\Tl\Type\InputSingleMedia
{
    use ConstructorTrait;

    public const TL = 'inputSingleMedia';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia $media,
        public int $random_id,
        public string $message,
        public ?array $entities = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            media: Hydrator::object($data['media'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class),
            random_id: (int) ($data['random_id'] ?? 0),
            message: (string) ($data['message'] ?? ''),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
        );
    }
}
