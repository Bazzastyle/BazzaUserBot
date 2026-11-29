<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a business chat deep link » created by the current account.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/businessChatLink.html
 *
 * @param string $link [Business chat deep
 *     link](https://core.telegram.org/api/links#business-chat-links).
 * @param string $message Message to pre-fill in the message input field.
 * @param int $views Number of times the link was resolved (clicked/scanned/etc...).
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param string|null $title Human-readable name of the link, to simplify management in the UI (only
 *     visible to the creator of the link).
 */
final readonly class BusinessChatLink implements \Bazzastyle\BazzaUserBot\Tl\Type\BusinessChatLink
{
    use ConstructorTrait;

    public const TL = 'businessChatLink';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $link,
        public string $message,
        public int $views,
        public ?array $entities = null,
        public ?string $title = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            link: (string) ($data['link'] ?? ''),
            message: (string) ($data['message'] ?? ''),
            views: (int) ($data['views'] ?? 0),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
        );
    }
}
