<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * transcriptionModel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/transcriptionModel.html
 *
 * @param Type\Document $document
 * @param list<string> $languages
 * @param int $version
 */
final readonly class TranscriptionModel implements \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionModel
{
    use ConstructorTrait;

    public const TL = 'transcriptionModel';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $document,
        public array $languages,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            languages: (array) Hydrator::deep($data['languages'] ?? []),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
