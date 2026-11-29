<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Telegram Premium promotion information
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.premiumPromo.html
 *
 * @param string $status_text Description of the current state of the user's Telegram Premium
 *     subscription
 * @param list<Type\MessageEntity> $status_entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param list<string> $video_sections A list of [premium feature identifiers
 *     »](https://core.telegram.org/api/premium), associated to
 *     each video
 * @param list<Type\Document> $videos A list of videos
 * @param list<Type\PremiumSubscriptionOption> $period_options Telegram Premium subscription options
 * @param list<Type\User> $users Related user information
 */
final readonly class PremiumPromo implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PremiumPromo
{
    use ConstructorTrait;

    public const TL = 'help.premiumPromo';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $status_text,
        public array $status_entities,
        public array $video_sections,
        public array $videos,
        public array $period_options,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            status_text: (string) ($data['status_text'] ?? ''),
            status_entities: Hydrator::list($data['status_entities'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class),
            video_sections: (array) Hydrator::deep($data['video_sections'] ?? []),
            videos: Hydrator::list($data['videos'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            period_options: Hydrator::list($data['period_options'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PremiumSubscriptionOption::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
