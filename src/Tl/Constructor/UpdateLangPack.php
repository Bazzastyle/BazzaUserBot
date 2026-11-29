<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Language pack updated
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateLangPack.html
 *
 * @param Type\LangPackDifference $difference Changed strings
 */
final readonly class UpdateLangPack implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateLangPack';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference $difference,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            difference: Hydrator::object($data['difference'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\LangPackDifference::class),
        );
    }
}
