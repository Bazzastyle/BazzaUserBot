<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Changes in the data center configuration options.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDcOptions.html
 *
 * @param list<Type\DcOption> $dc_options New connection options
 */
final readonly class UpdateDcOptions implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDcOptions';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $dc_options,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc_options: Hydrator::list($data['dc_options'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\DcOption::class),
        );
    }
}
