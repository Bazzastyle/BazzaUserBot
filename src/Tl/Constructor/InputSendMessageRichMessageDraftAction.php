<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputSendMessageRichMessageDraftAction attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputSendMessageRichMessageDraftAction.html
 *
 * @param int $random_id
 * @param Type\InputRichMessage $rich_message
 * @param bool $can_stop
 * @param bool $keep_on_stop
 */
final readonly class InputSendMessageRichMessageDraftAction implements \Bazzastyle\BazzaUserBot\Tl\Type\SendMessageAction
{
    use ConstructorTrait;

    public const TL = 'inputSendMessageRichMessageDraftAction';
    public const FLAG_TRUE = ['can_stop', 'keep_on_stop'];

    public function __construct(
        public int $random_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage $rich_message,
        public bool $can_stop = false,
        public bool $keep_on_stop = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            random_id: (int) ($data['random_id'] ?? 0),
            rich_message: Hydrator::object($data['rich_message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage::class),
            can_stop: (bool) ($data['can_stop'] ?? false),
            keep_on_stop: (bool) ($data['keep_on_stop'] ?? false),
        );
    }
}
