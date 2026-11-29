<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Ephemeral;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * ephemeral.welcomeMessages attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/ephemeral.welcomeMessages.html
 *
 * @param int $hash
 * @param list<Type\EphemeralMessage> $messages
 */
final readonly class WelcomeMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Ephemeral\WelcomeMessages
{
    use ConstructorTrait;

    public const TL = 'ephemeral.welcomeMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $messages,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\EphemeralMessage::class),
        );
    }
}
