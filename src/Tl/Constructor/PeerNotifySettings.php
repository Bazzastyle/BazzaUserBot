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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerNotifySettings.html
 *
 * @param bool|null $show_previews (Ternary value) If set, indicates whether or not to display
 *     previews of messages in notifications; otherwise the default
 *     behavior should be used.
 * @param bool|null $silent (Ternary value) If set, indicates whether to mute or unmute the peer;
 *     otherwise the default behavior should be used.
 * @param int|null $mute_until Mute all notifications until this date
 * @param Type\NotificationSound|null $ios_sound Notification sound for the official iOS application
 * @param Type\NotificationSound|null $android_sound Notification sound for the official android
 *     application
 * @param Type\NotificationSound|null $other_sound Notification sound for other applications
 * @param bool|null $stories_muted Whether story notifications should be disabled.
 * @param bool|null $stories_hide_sender Whether the sender name should be displayed in story
 *     notifications.
 * @param Type\NotificationSound|null $stories_ios_sound Sound for story notifications on the
 *     official iOS application
 * @param Type\NotificationSound|null $stories_android_sound Sound for story notifications on the
 *     official Android application
 * @param Type\NotificationSound|null $stories_other_sound Sound for story notifications on other
 *     applications
 */
final readonly class PeerNotifySettings implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings
{
    use ConstructorTrait;

    public const TL = 'peerNotifySettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?bool $show_previews = null,
        public ?bool $silent = null,
        public ?int $mute_until = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $ios_sound = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $android_sound = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $other_sound = null,
        public ?bool $stories_muted = null,
        public ?bool $stories_hide_sender = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $stories_ios_sound = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $stories_android_sound = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound $stories_other_sound = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            show_previews: isset($data['show_previews']) ? (bool) $data['show_previews'] : null,
            silent: isset($data['silent']) ? (bool) $data['silent'] : null,
            mute_until: isset($data['mute_until']) ? (int) $data['mute_until'] : null,
            ios_sound: isset($data['ios_sound']) ? Hydrator::object($data['ios_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
            android_sound: isset($data['android_sound']) ? Hydrator::object($data['android_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
            other_sound: isset($data['other_sound']) ? Hydrator::object($data['other_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
            stories_muted: isset($data['stories_muted']) ? (bool) $data['stories_muted'] : null,
            stories_hide_sender: isset($data['stories_hide_sender']) ? (bool) $data['stories_hide_sender'] : null,
            stories_ios_sound: isset($data['stories_ios_sound']) ? Hydrator::object($data['stories_ios_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
            stories_android_sound: isset($data['stories_android_sound']) ? Hydrator::object($data['stories_android_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
            stories_other_sound: isset($data['stories_other_sound']) ? Hydrator::object($data['stories_other_sound'], \Bazzastyle\BazzaUserBot\Tl\Type\NotificationSound::class) : null,
        );
    }
}
