<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * sendMessageStopDraftAction attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageStopDraftAction.html
 *
 * @param int $random_id
 */
final readonly class SendMessageStopDraftAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageStopDraftAction';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $random_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            random_id: (int) ($data['random_id'] ?? 0),
        );
    }
}
