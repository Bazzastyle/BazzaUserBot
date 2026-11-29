<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an Instant View webpage.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.webPage.html
 *
 * @param Type\WebPage $webpage The instant view webpage.
 * @param list<Type\Chat> $chats Chats mentioned in the webpage.
 * @param list<Type\User> $users Users mentioned in the webpage.
 */
final readonly class WebPage implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\WebPage
{
    use ConstructorTrait;

    public const TL = 'messages.webPage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WebPage $webpage,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            webpage: Hydrator::object($data['webpage'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WebPage::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
