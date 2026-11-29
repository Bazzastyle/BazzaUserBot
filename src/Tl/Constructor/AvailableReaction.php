<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Animations associated with a message reaction
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/availableReaction.html
 *
 * @param string $reaction Reaction emoji
 * @param string $title Reaction description
 * @param Type\Document $static_icon Static icon for the reaction
 * @param Type\Document $appear_animation The animated sticker to show when the user opens the
 *     reaction dropdown
 * @param Type\Document $select_animation The animated sticker to show when the user hovers over the
 *     reaction
 * @param Type\Document $activate_animation The animated sticker to show when the reaction is chosen
 *     and activated
 * @param Type\Document $effect_animation The background effect (still an animated sticker) to play
 *     under the `activate_animation`, when the reaction is
 *     chosen and activated
 * @param bool $inactive If not set, the reaction can be added to new messages and enabled in chats.
 * @param bool $premium Whether this reaction can only be used by Telegram Premium users
 * @param Type\Document|null $around_animation The animation that plays around the button when you
 *     press an existing reaction (played together with
 *     `center_icon`).
 * @param Type\Document|null $center_icon The animation of the emoji inside the button when you
 *     press an existing reaction (played together with
 *     `around_animation`).
 */
final readonly class AvailableReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\AvailableReaction
{
    use ConstructorTrait;

    public const TL = 'availableReaction';
    public const FLAG_TRUE = ['inactive', 'premium'];

    public function __construct(
        public string $reaction,
        public string $title,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $static_icon,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $appear_animation,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $select_animation,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $activate_animation,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $effect_animation,
        public bool $inactive = false,
        public bool $premium = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $around_animation = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $center_icon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reaction: (string) ($data['reaction'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            static_icon: Hydrator::object($data['static_icon'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            appear_animation: Hydrator::object($data['appear_animation'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            select_animation: Hydrator::object($data['select_animation'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            activate_animation: Hydrator::object($data['activate_animation'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            effect_animation: Hydrator::object($data['effect_animation'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            inactive: (bool) ($data['inactive'] ?? false),
            premium: (bool) ($data['premium'] ?? false),
            around_animation: isset($data['around_animation']) ? Hydrator::object($data['around_animation'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            center_icon: isset($data['center_icon']) ? Hydrator::object($data['center_icon'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
        );
    }
}
