<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user should enter an additional comment for the moderators, and then messages.report must be
 *     re-invoked, passing the comment to messages.report.message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/reportResultAddComment.html
 *
 * @param string $option The
 *     [messages.report](https://docs.madelineproto.xyz/API_docs/methods/messages.report.html)
 *     method must be re-invoked, passing this option to `option`
 * @param bool $optional Whether this step can be skipped by the user, passing an empty `message` to
 *     [messages.report](https://docs.madelineproto.xyz/API_docs/methods/messages.report.html),
 *     or if a non-empty `message` is mandatory.
 */
final readonly class ReportResultAddComment implements \Bazzastyle\BazzaUserBot\Tl\Type\ReportResult
{
    use ConstructorTrait;

    public const TL = 'reportResultAddComment';
    public const FLAG_TRUE = ['optional'];

    public function __construct(
        public string $option,
        public bool $optional = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            option: (string) ($data['option'] ?? ''),
            optional: (bool) ($data['optional'] ?? false),
        );
    }
}
