<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * messages.botWidgetQueryAnswer attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.botWidgetQueryAnswer.html
 *
 * @param string|null $result
 */
final readonly class BotWidgetQueryAnswer implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\BotWidgetQueryAnswer
{
    use ConstructorTrait;

    public const TL = 'messages.botWidgetQueryAnswer';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $result = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            result: isset($data['result']) ? (string) $data['result'] : null,
        );
    }
}
