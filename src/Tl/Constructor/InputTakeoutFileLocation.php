<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to download a JSON file that will contain all personal data related to features that do not
 *     have a specialized takeout method yet, see here » for more info on the takeout API.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputTakeoutFileLocation.html
 */
final readonly class InputTakeoutFileLocation implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputTakeoutFileLocation';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
