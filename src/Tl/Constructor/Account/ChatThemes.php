<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Available chat themes
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.chatThemes.html
 *
 * @param int $hash Hash to pass to the method that returned this constructor, to avoid refetching
 *     the result if it hasn't changed.
 * @param list<Type\ChatTheme> $themes Themes.
 * @param list<Type\Chat> $chats Chats mentioned in the `themes` field.
 * @param list<Type\User> $users Users mentioned in the `themes` field.
 * @param string|null $next_offset
 */
final readonly class ChatThemes implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ChatThemes
{
    use ConstructorTrait;

    public const TL = 'account.chatThemes';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $themes,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            themes: Hydrator::list($data['themes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
