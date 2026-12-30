<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feedSourcesSettings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feedSourcesSettings.html
 *
 * @param bool $exclude_archive
 * @param list<int>|null $filter_ids
 */
final readonly class FeedSourcesSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\FeedSourcesSettings
{
    use ConstructorTrait;

    public const TL = 'feedSourcesSettings';
    public const FLAG_TRUE = ['exclude_archive'];

    public function __construct(
        public bool $exclude_archive = false,
        public ?array $filter_ids = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            exclude_archive: (bool) ($data['exclude_archive'] ?? false),
            filter_ids: isset($data['filter_ids']) ? Hydrator::deep($data['filter_ids']) : null,
        );
    }
}
