<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A set of useful suggestions and a PSA/MTProxy sponsored peer, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.promoData.html
 *
 * @param int $expires Unixtime when to re-invoke
 *     [help.getPromoData](https://docs.madelineproto.xyz/API_docs/methods/help.getPromoData.html).
 * @param list<string> $pending_suggestions Contains a list of [pending suggestions
 *     »](https://core.telegram.org/api/config#basic-suggestions).
 * @param list<string> $dismissed_suggestions Contains a list of [inverted suggestions
 *     »](https://core.telegram.org/api/config#inverted-suggestions).
 * @param list<Type\Chat> $chats Chat info
 * @param list<Type\User> $users User info
 * @param bool $proxy Set when connecting using an MTProxy that has configured an associated peer
 *     (that will be passed in `peer`, i.e. the channel that sponsored the MTProxy)
 *     that should be pinned on top of the chat list.
 * @param Type\Peer|null $peer MTProxy/PSA peer
 * @param string|null $psa_type For Public Service Announcement `peer`s, indicates the type of the
 *     PSA.
 * @param string|null $psa_message For Public Service Announcement `peer`s, contains the PSA itself.
 * @param Type\PendingSuggestion|null $custom_pending_suggestion Contains a list of [custom pending
 *     suggestions
 *     »](https://core.telegram.org/api/config#custom-suggestions).
 */
final readonly class PromoData implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PromoData
{
    use ConstructorTrait;

    public const TL = 'help.promoData';
    public const FLAG_TRUE = ['proxy'];

    public function __construct(
        public int $expires,
        public array $pending_suggestions,
        public array $dismissed_suggestions,
        public array $chats,
        public array $users,
        public bool $proxy = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer = null,
        public ?string $psa_type = null,
        public ?string $psa_message = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PendingSuggestion $custom_pending_suggestion = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: (int) ($data['expires'] ?? 0),
            pending_suggestions: (array) Hydrator::deep($data['pending_suggestions'] ?? []),
            dismissed_suggestions: (array) Hydrator::deep($data['dismissed_suggestions'] ?? []),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            proxy: (bool) ($data['proxy'] ?? false),
            peer: isset($data['peer']) ? Hydrator::object($data['peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            psa_type: isset($data['psa_type']) ? (string) $data['psa_type'] : null,
            psa_message: isset($data['psa_message']) ? (string) $data['psa_message'] : null,
            custom_pending_suggestion: isset($data['custom_pending_suggestion']) ? Hydrator::object($data['custom_pending_suggestion'], \Bazzastyle\BazzaUserBot\Tl\Type\PendingSuggestion::class) : null,
        );
    }
}
