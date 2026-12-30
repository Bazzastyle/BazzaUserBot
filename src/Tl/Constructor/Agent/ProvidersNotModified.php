<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Agent;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * agent.providersNotModified attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/agent.providersNotModified.html
 */
final readonly class ProvidersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Agent\Providers
{
    use ConstructorTrait;

    public const TL = 'agent.providersNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
