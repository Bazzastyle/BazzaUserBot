<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feedSettings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feedSettings.html
 *
 * @param list<int> $filter_ids
 * @param bool $exclude_archive
 * @param bool $open_added
 * @param bool $expanded_view
 * @param string|null $for_you_translate_to_lang
 * @param list<string>|null $for_you_do_not_translate_langs
 */
final readonly class FeedSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings
{
    use ConstructorTrait;

    public const TL = 'feedSettings';
    public const FLAG_TRUE = ['exclude_archive', 'open_added', 'expanded_view'];

    public function __construct(
        public array $filter_ids,
        public bool $exclude_archive = false,
        public bool $open_added = false,
        public bool $expanded_view = false,
        public ?string $for_you_translate_to_lang = null,
        public ?array $for_you_do_not_translate_langs = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter_ids: (array) Hydrator::deep($data['filter_ids'] ?? []),
            exclude_archive: (bool) ($data['exclude_archive'] ?? false),
            open_added: (bool) ($data['open_added'] ?? false),
            expanded_view: (bool) ($data['expanded_view'] ?? false),
            for_you_translate_to_lang: isset($data['for_you_translate_to_lang']) ? (string) $data['for_you_translate_to_lang'] : null,
            for_you_do_not_translate_langs: isset($data['for_you_do_not_translate_langs']) ? Hydrator::deep($data['for_you_do_not_translate_langs']) : null,
        );
    }
}
