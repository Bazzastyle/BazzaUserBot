<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a webpage preview.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.webPagePreview.html
 *
 * @param Type\MessageMedia $media The
 *     [messageMediaWebPage](https://docs.madelineproto.xyz/API_docs/constructors/messageMediaWebPage.html)
 *     or a
 *     [messageMediaEmpty](https://docs.madelineproto.xyz/API_docs/constructors/messageMediaEmpty.html)
 *     if there is no preview.
 * @param list<Type\Chat> $chats Chats mentioned in the `gift` field.
 * @param list<Type\User> $users Users mentioned within the `media` object.
 */
final readonly class WebPagePreview implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WebPagePreview
{
    use ConstructorTrait;

    public const TL = 'messages.webPagePreview';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            media: Hydrator::object($data['media'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
