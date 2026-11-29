<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * This user requires us to buy a Premium subscription in order to contact them.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/requirementToContactPremium.html
 */
final readonly class RequirementToContactPremium implements \Bazzastyle\BazzaUserBot\Tl\Type\RequirementToContact
{
    use ConstructorTrait;

    public const TL = 'requirementToContactPremium';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
