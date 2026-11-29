<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * dialogCommunity attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogCommunity.html
 *
 * @param int $community_id
 * @param Type\PeerNotifySettings $notify_settings
 * @param bool $pinned
 */
final readonly class DialogCommunity implements \Bazzastyle\BazzaUserBot\Tl\Type\Dialog
{
    use ConstructorTrait;

    public const TL = 'dialogCommunity';
    public const FLAG_TRUE = ['pinned'];

    public function __construct(
        public int $community_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
        public bool $pinned = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            community_id: (int) ($data['community_id'] ?? 0),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
            pinned: (bool) ($data['pinned'] ?? false),
        );
    }
}
