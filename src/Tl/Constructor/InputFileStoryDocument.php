<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to edit the thumbnail/static preview of a story, see here » for more info on the full flow.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputFileStoryDocument.html
 *
 * @param Type\InputDocument $id The old story video.
 */
final readonly class InputFileStoryDocument implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFile
{
    use ConstructorTrait;

    public const TL = 'inputFileStoryDocument';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::object($data['id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class),
        );
    }
}
