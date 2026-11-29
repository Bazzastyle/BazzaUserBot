<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * View, forward counter + info about replies of a specific message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageViews.html
 *
 * @param int|null $views View count of message
 * @param int|null $forwards Forward count of message
 * @param Type\MessageReplies|null $replies Reply and
 *     [thread](https://core.telegram.org/api/threads)
 *     information of message
 */
final readonly class MessageViews implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageViews
{
    use ConstructorTrait;

    public const TL = 'messageViews';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $views = null,
        public ?int $forwards = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReplies $replies = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            views: isset($data['views']) ? (int) $data['views'] : null,
            forwards: isset($data['forwards']) ? (int) $data['forwards'] : null,
            replies: isset($data['replies']) ? Hydrator::object($data['replies'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplies::class) : null,
        );
    }
}
