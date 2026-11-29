<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User is uploading a voice message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/sendMessageUploadAudioAction.html
 *
 * @param int $progress Progress percentage
 */
final readonly class SendMessageUploadAudioAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'sendMessageUploadAudioAction';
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
