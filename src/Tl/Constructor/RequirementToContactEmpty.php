<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This user can be freely contacted.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requirementToContactEmpty.html
 */
final readonly class RequirementToContactEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\RequirementToContact
{
    use ConstructorTrait;

    public const TL = 'requirementToContactEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
