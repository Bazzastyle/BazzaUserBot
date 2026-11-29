<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates to a bot that a webview was closed and an inline message was sent on behalf of the user
 *     using messages.sendWebViewResultMessage
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWebViewResultSent.html
 *
 * @param int $query_id Web app interaction ID
 */
final readonly class UpdateWebViewResultSent implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWebViewResultSent';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $query_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            query_id: (int) ($data['query_id'] ?? 0),
        );
    }
}
