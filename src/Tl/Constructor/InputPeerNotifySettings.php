<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Notification settings.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPeerNotifySettings.html
 *
 * @param bool|null $show_previews If the text of the message shall be displayed in notification
 * @param bool|null $silent Peer was muted?
 * @param int|null $mute_until Date until which all notifications shall be switched off
 * @param Type\NotificationSound|null $sound Identifier of an audio file to play for notifications.
 * @param bool|null $stories_muted Whether story notifications should be disabled.
 * @param bool|null $stories_hide_sender Whether the sender name should be displayed in story
 *     notifications.
 * @param Type\NotificationSound|null $stories_sound Identifier of an audio file to play for story
 *     notifications.
 */
final readonly class InputPeerNotifySettings implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPeerNotifySettings
{
    use ConstructorTrait;

    public const TL = 'inputPeerNotifySettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?bool $show_previews = null,
        public ?bool $silent = null,
        public ?int $mute_until = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $sound = null,
        public ?bool $stories_muted = null,
        public ?bool $stories_hide_sender = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $stories_sound = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            show_previews: isset($data['show_previews']) ? (bool) $data['show_previews'] : null,
            silent: isset($data['silent']) ? (bool) $data['silent'] : null,
            mute_until: isset($data['mute_until']) ? (int) $data['mute_until'] : null,
            sound: isset($data['sound']) ? Hydrator::object($data['sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
            stories_muted: isset($data['stories_muted']) ? (bool) $data['stories_muted'] : null,
            stories_hide_sender: isset($data['stories_hide_sender']) ? (bool) $data['stories_hide_sender'] : null,
            stories_sound: isset($data['stories_sound']) ? Hydrator::object($data['stories_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
        );
    }
}
