<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputShareThemeGift attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputShareThemeGift.html
 *
 * @param Type\InputSavedStarGift $stargift
 */
final readonly class InputShareThemeGift implements \Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme
{
    use ConstructorTrait;

    public const TL = 'inputShareThemeGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift $stargift,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stargift: Hydrator::object($data['stargift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift::class),
        );
    }
}
