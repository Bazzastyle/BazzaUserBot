<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Bots;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * bots.requestedButton attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/bots.requestedButton.html
 *
 * @param string $webapp_req_id
 */
final readonly class RequestedButton implements \Bazzastyle\BazzaUserBot\Tl\Type\Bots\RequestedButton
{
    use ConstructorTrait;

    public const TL = 'bots.requestedButton';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $webapp_req_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            webapp_req_id: (string) ($data['webapp_req_id'] ?? ''),
        );
    }
}
