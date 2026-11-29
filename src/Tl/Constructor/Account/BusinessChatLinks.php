<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about business chat deep links » created by the current account.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.businessChatLinks.html
 *
 * @param list<Type\BusinessChatLink> $links Links
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class BusinessChatLinks implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\BusinessChatLinks
{
    use ConstructorTrait;

    public const TL = 'account.businessChatLinks';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $links,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            links: Hydrator::list($data['links'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessChatLink::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
