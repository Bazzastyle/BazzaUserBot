<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reaction notification settings, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reactionsNotifySettings.html
 *
 * @param Type\NotificationSound $sound [Notification sound for reactions
 *     »](https://core.telegram.org/api/ringtones)
 * @param bool $show_previews If false, [push notifications
 *     »](https://core.telegram.org/api/push-updates) about message/story
 *     reactions will only be of type `REACT_HIDDEN`/`REACT_STORY_HIDDEN`,
 *     without any information about the reacted-to story or the reaction
 *     itself.
 * @param Type\ReactionNotificationsFrom|null $messages_notify_from Message reaction notification
 *     settings, if not set completely
 *     disables notifications/updates
 *     about message reactions.
 * @param Type\ReactionNotificationsFrom|null $stories_notify_from Story reaction notification
 *     settings, if not set completely
 *     disables notifications/updates
 *     about reactions to stories.
 * @param Type\ReactionNotificationsFrom|null $poll_votes_notify_from
 */
final readonly class ReactionsNotifySettings implements \Bazzastyle\BazzaUserBot\Tl\Type\ReactionsNotifySettings
{
    use ConstructorTrait;

    public const TL = 'reactionsNotifySettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $sound,
        public bool $show_previews,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom $messages_notify_from = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom $stories_notify_from = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom $poll_votes_notify_from = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sound: Hydrator::object($data['sound'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class),
            show_previews: (bool) ($data['show_previews'] ?? false),
            messages_notify_from: isset($data['messages_notify_from']) ? Hydrator::object($data['messages_notify_from'], \Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom::class) : null,
            stories_notify_from: isset($data['stories_notify_from']) ? Hydrator::object($data['stories_notify_from'], \Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom::class) : null,
            poll_votes_notify_from: isset($data['poll_votes_notify_from']) ? Hydrator::object($data['poll_votes_notify_from'], \Bazzastyle\BazzaUserBot\Tl\Type\ReactionNotificationsFrom::class) : null,
        );
    }
}
