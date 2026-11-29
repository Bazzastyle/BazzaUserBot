<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the latest telegram Terms Of Service
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.termsOfService.html
 *
 * @param Type\DataJSON $id ID of the new terms
 * @param string $text Text of the new terms
 * @param list<Type\MessageEntity> $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 * @param bool $popup Whether a prompt must be showed to the user, in order to accept the new terms.
 * @param int|null $min_age_confirm Minimum age required to sign up to telegram, the user must
 *     confirm that they is older than the minimum age.
 */
final readonly class TermsOfService implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\TermsOfService
{
    use ConstructorTrait;

    public const TL = 'help.termsOfService';
    public const FLAG_TRUE = ['popup'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $id,
        public string $text,
        public array $entities,
        public bool $popup = false,
        public ?int $min_age_confirm = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::object($data['id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            text: (string) ($data['text'] ?? ''),
            entities: Hydrator::list($data['entities'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class),
            popup: (bool) ($data['popup'] ?? false),
            min_age_confirm: isset($data['min_age_confirm']) ? (int) $data['min_age_confirm'] : null,
        );
    }
}
