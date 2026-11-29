<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateGroupCallMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallMessage.html
 *
 * @param Type\InputGroupCall $call
 * @param Type\GroupCallMessage $message
 */
final readonly class UpdateGroupCallMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGroupCallMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallMessage $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallMessage::class),
        );
    }
}
