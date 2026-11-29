<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a business chat deep link » to be created by the current account.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBusinessChatLink.html
 *
 * @param string $message Message to pre-fill in the message input field.
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param string|null $title Human-readable name of the link, to simplify management in the UI (only
 *     visible to the creator of the link).
 */
final readonly class InputBusinessChatLink implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBusinessChatLink
{
    use ConstructorTrait;

    public const TL = 'inputBusinessChatLink';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $message,
        public ?array $entities = null,
        public ?string $title = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
        );
    }
}
