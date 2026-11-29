<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a message draft.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/draftMessage.html
 *
 * @param string $message The draft
 * @param int $date Date of last update of the draft.
 * @param bool $no_webpage Whether no webpage preview will be generated
 * @param bool $invert_media If set, any eventual webpage preview will be shown on top of the
 *     message instead of at the bottom.
 * @param Type\InputReplyTo|null $reply_to If set, indicates that the message should be sent in
 *     reply to the specified message or story.
 * @param list<Type\MessageEntity>|null $entities Message
 *     [entities](https://core.telegram.org/api/entities)
 *     for styled text.
 * @param Type\InputMedia|null $media Media.
 * @param int|null $effect A [message effect that should be played as specified here
 *     »](https://core.telegram.org/api/effects).
 * @param Type\SuggestedPost|null $suggested_post Used to [suggest a post to a channel, see here
 *     »](https://core.telegram.org/api/suggested-posts)
 *     for more info on the full flow.
 * @param Type\RichMessage|null $rich_message
 * @param Type\InputAiComposeStyle|null $ai_style
 */
final readonly class DraftMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage
{
    use ConstructorTrait;

    public const TL = 'draftMessage';
    public const FLAG_TRUE = ['no_webpage', 'invert_media'];

    public function __construct(
        public string $message,
        public int $date,
        public bool $no_webpage = false,
        public bool $invert_media = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo $reply_to = null,
        public ?array $entities = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputMedia $media = null,
        public ?int $effect = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost $suggested_post = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RichMessage $rich_message = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeStyle $ai_style = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            no_webpage: (bool) ($data['no_webpage'] ?? false),
            invert_media: (bool) ($data['invert_media'] ?? false),
            reply_to: isset($data['reply_to']) ? Hydrator::object($data['reply_to'], \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class) : null,
            effect: isset($data['effect']) ? (int) $data['effect'] : null,
            suggested_post: isset($data['suggested_post']) ? Hydrator::object($data['suggested_post'], \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost::class) : null,
            rich_message: isset($data['rich_message']) ? Hydrator::object($data['rich_message'], \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage::class) : null,
            ai_style: isset($data['ai_style']) ? Hydrator::object($data['ai_style'], \Bazzastyle\BazzaUserBot\Tl\Type\InputAiComposeStyle::class) : null,
        );
    }
}
