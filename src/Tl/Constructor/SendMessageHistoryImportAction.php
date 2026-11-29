<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chat history is being imported
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageHistoryImportAction.html
 *
 * @param int $progress Progress percentage
 */
final readonly class SendMessageHistoryImportAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageHistoryImportAction';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $progress,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            progress: (int) ($data['progress'] ?? 0),
        );
    }
}
