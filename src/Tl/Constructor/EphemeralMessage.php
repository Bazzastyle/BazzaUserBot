<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * ephemeralMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/ephemeralMessage.html
 *
 * @param int $id
 * @param Type\Peer $from_id
 * @param int $receiver_id
 * @param int $date
 * @param string $message
 * @param bool $out
 * @param bool $welcome_template
 * @param bool $invert_media
 * @param bool $noforwards
 * @param bool $transcribed
 * @param Type\Peer|null $peer_id
 * @param int|null $top_msg_id
 * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
 * @param list<Type\MessageEntity>|null $entities
 * @param Type\MessageMedia|null $media
 * @param Type\ReplyMarkup|null $reply_markup
 * @param Type\MessageReplyHeader|null $reply_to
 * @param Type\RichMessage|null $rich_message
 * @param int|null $chat_instance
 * @param int|null $anchor_msg_id
 */
final readonly class EphemeralMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\EphemeralMessage
{
    use ConstructorTrait;

    public const TL = 'ephemeralMessage';
    public const FLAG_TRUE = ['out', 'welcome_template', 'invert_media', 'noforwards', 'transcribed'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public int $receiver_id,
        public int $date,
        public string $message,
        public bool $out = false,
        public bool $welcome_template = false,
        public bool $invert_media = false,
        public bool $noforwards = false,
        public bool $transcribed = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id = null,
        public ?int $top_msg_id = null,
        public ?array $transcription_timestamps = null,
        public ?array $entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader $reply_to = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RichMessage $rich_message = null,
        public ?int $chat_instance = null,
        public ?int $anchor_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            receiver_id: (int) ($data['receiver_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            message: (string) ($data['message'] ?? ''),
            out: (bool) ($data['out'] ?? false),
            welcome_template: (bool) ($data['welcome_template'] ?? false),
            invert_media: (bool) ($data['invert_media'] ?? false),
            noforwards: (bool) ($data['noforwards'] ?? false),
            transcribed: (bool) ($data['transcribed'] ?? false),
            peer_id: isset($data['peer_id']) ? Hydrator::object($data['peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
            transcription_timestamps: isset($data['transcription_timestamps']) ? Hydrator::list($data['transcription_timestamps'], \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
            reply_to: isset($data['reply_to']) ? Hydrator::object($data['reply_to'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader::class) : null,
            rich_message: isset($data['rich_message']) ? Hydrator::object($data['rich_message'], \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage::class) : null,
            chat_instance: isset($data['chat_instance']) ? (int) $data['chat_instance'] : null,
            anchor_msg_id: isset($data['anchor_msg_id']) ? (int) $data['anchor_msg_id'] : null,
        );
    }
}
