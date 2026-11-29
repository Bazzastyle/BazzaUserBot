<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Toncenter;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * toncenter.apiResponse attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/toncenter.apiResponse.html
 *
 * @param Type\DataJSON $response
 */
final readonly class ApiResponse implements \Bazzastyle\BazzaUserBot\Tl\Type\Toncenter\ApiResponse
{
    use ConstructorTrait;

    public const TL = 'toncenter.apiResponse';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $response,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            response: Hydrator::object($data['response'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
