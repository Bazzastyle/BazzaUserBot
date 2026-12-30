<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Media result
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInlineMediaResult.html
 *
 * @param string $id Result ID
 * @param string $type Result type (see [bot API
 *     docs](https://core.telegram.org/bots/api#inlinequeryresult))
 * @param Type\BotInlineMessage $send_message Depending on the `type` and on the
 *     [constructor](https://docs.madelineproto.xyz/API_docs/types/BotInlineMessage.html),
 *     contains the caption of the media or the content of
 *     the message to be sent **instead** of the media
 * @param bool $transcribed
 * @param Type\Photo|null $photo If type is `photo`, the photo to send
 * @param Type\Document|null $document If type is `document`, the document to send
 * @param string|null $title Result title
 * @param string|null $description Description
 * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
 */
final readonly class BotInlineMediaResult implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineResult
{
    use ConstructorTrait;

    public const TL = 'botInlineMediaResult';
    public const FLAG_TRUE = ['transcribed'];

    public function __construct(
        public string $id,
        public string $type,
        public \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage $send_message,
        public bool $transcribed = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $document = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?array $transcription_timestamps = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            send_message: Hydrator::object($data['send_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BotInlineMessage::class),
            transcribed: (bool) ($data['transcribed'] ?? false),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            document: isset($data['document']) ? Hydrator::object($data['document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            transcription_timestamps: isset($data['transcription_timestamps']) ? Hydrator::list($data['transcription_timestamps'], \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp::class) : null,
        );
    }
}
