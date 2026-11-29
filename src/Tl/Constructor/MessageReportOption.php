<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Report menu option
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageReportOption.html
 *
 * @param string $text Option title
 * @param string $option Option identifier: if the user selects this option, re-invoke
 *     [messages.report](https://docs.madelineproto.xyz/API_docs/methods/messages.report.html),
 *     passing this option to `option`
 */
final readonly class MessageReportOption implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageReportOption
{
    use ConstructorTrait;

    public const TL = 'messageReportOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $text,
        public string $option,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: (string) ($data['text'] ?? ''),
            option: (string) ($data['option'] ?? ''),
        );
    }
}
