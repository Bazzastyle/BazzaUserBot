<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * voipModel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/voipModel.html
 *
 * @param Type\Document $document
 * @param int $version
 */
final readonly class VoipModel implements \Bazzastyle\BazzaUserBot\Tl\Type\VoipModel
{
    use ConstructorTrait;

    public const TL = 'voipModel';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $document,
        public int $version,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            version: (int) ($data['version'] ?? 0),
        );
    }
}
