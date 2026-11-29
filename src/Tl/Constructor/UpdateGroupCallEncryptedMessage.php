<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateGroupCallEncryptedMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallEncryptedMessage.html
 *
 * @param Type\InputGroupCall $call
 * @param Type\Peer $from_id
 * @param string $encrypted_message
 */
final readonly class UpdateGroupCallEncryptedMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGroupCallEncryptedMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public string $encrypted_message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            encrypted_message: (string) ($data['encrypted_message'] ?? ''),
        );
    }
}
