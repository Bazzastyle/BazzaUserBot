<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Suggested folders
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialogFilterSuggested.html
 *
 * @param Type\DialogFilter $filter [Folder info](https://core.telegram.org/api/folders)
 * @param string $description [Folder](https://core.telegram.org/api/folders) description
 */
final readonly class DialogFilterSuggested implements \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilterSuggested
{
    use ConstructorTrait;

    public const TL = 'dialogFilterSuggested';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter $filter,
        public string $description,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter: Hydrator::object($data['filter'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DialogFilter::class),
            description: (string) ($data['description'] ?? ''),
        );
    }
}
