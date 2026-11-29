<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Changes in notification settings.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNotifySettings.html
 *
 * @param Type\NotifyPeer $peer Notification source
 * @param Type\PeerNotifySettings $notify_settings New notification settings
 */
final readonly class UpdateNotifySettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNotifySettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\NotifyPeer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\NotifyPeer::class),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
        );
    }
}
