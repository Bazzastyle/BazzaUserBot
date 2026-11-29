<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains media autosave settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.autoSaveSettings.html
 *
 * @param Type\AutoSaveSettings $users_settings Default media autosave settings for private chats
 * @param Type\AutoSaveSettings $chats_settings Default media autosave settings for [groups and
 *     supergroups](https://core.telegram.org/api/channel)
 * @param Type\AutoSaveSettings $broadcasts_settings Default media autosave settings for
 *     [channels](https://core.telegram.org/api/channel)
 * @param list<Type\AutoSaveException> $exceptions Peer-specific granular autosave settings
 * @param list<Type\Chat> $chats Chats mentioned in the peer-specific granular autosave settings
 * @param list<Type\User> $users Users mentioned in the peer-specific granular autosave settings
 */
final readonly class AutoSaveSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\AutoSaveSettings
{
    use ConstructorTrait;

    public const TL = 'account.autoSaveSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings $users_settings,
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings $chats_settings,
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings $broadcasts_settings,
        public array $exceptions,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users_settings: Hydrator::object($data['users_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings::class),
            chats_settings: Hydrator::object($data['chats_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings::class),
            broadcasts_settings: Hydrator::object($data['broadcasts_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings::class),
            exceptions: Hydrator::list($data['exceptions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveException::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
