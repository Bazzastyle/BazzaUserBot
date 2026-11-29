<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a sent inline webview message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webViewMessageSent.html
 *
 * @param Type\InputBotInlineMessageID|null $msg_id Message ID
 */
final readonly class WebViewMessageSent implements \Bazzastyle\BazzaUserBot\Tl\Type\WebViewMessageSent
{
    use ConstructorTrait;

    public const TL = 'webViewMessageSent';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID $msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            msg_id: isset($data['msg_id']) ? Hydrator::object($data['msg_id'], \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessageID::class) : null,
        );
    }
}
