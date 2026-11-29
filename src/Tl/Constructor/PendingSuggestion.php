<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a custom pending suggestion ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pendingSuggestion.html
 *
 * @param string $suggestion The suggestion ID, can be passed to
 *     [help.dismissSuggestion](https://docs.madelineproto.xyz/API_docs/methods/help.dismissSuggestion.html).
 * @param Type\TextWithEntities $title Title of the suggestion.
 * @param Type\TextWithEntities $description Body of the suggestion.
 * @param string $url URL to open when the user clicks on the suggestion.
 */
final readonly class PendingSuggestion implements \Bazzastyle\BazzaUserBot\Tl\Type\PendingSuggestion
{
    use ConstructorTrait;

    public const TL = 'pendingSuggestion';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $suggestion,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $title,
        public \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $description,
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            suggestion: (string) ($data['suggestion'] ?? ''),
            title: Hydrator::object($data['title'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            description: Hydrator::object($data['description'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class),
            url: (string) ($data['url'] ?? ''),
        );
    }
}
