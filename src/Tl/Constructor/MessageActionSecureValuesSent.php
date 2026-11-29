<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Request for secure telegram passport values was sent
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSecureValuesSent.html
 *
 * @param list<Type\SecureValueType> $types Secure value types
 */
final readonly class MessageActionSecureValuesSent implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSecureValuesSent';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $types,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            types: Hydrator::list($data['types'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SecureValueType::class),
        );
    }
}
