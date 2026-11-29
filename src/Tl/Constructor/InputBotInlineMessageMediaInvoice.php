<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An invoice
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageMediaInvoice.html
 *
 * @param string $title Product name, 1-32 characters
 * @param string $description Product description, 1-255 characters
 * @param Type\Invoice $invoice The invoice
 * @param string $payload Bot-defined invoice payload, 1-128 bytes. This will not be displayed to
 *     the user, use for your internal processes.
 * @param string $provider Payments provider token, obtained via [Botfather](https://t.me/botfather)
 * @param Type\DataJSON $provider_data A JSON-serialized object for data about the invoice, which
 *     will be shared with the payment provider. A detailed
 *     description of the required fields should be provided by the
 *     payment provider.
 * @param Type\InputWebDocument|null $photo Invoice photo
 * @param Type\ReplyMarkup|null $reply_markup Inline keyboard
 */
final readonly class InputBotInlineMessageMediaInvoice implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageMediaInvoice';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
        public string $payload,
        public string $provider,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $provider_data,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument $photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            invoice: Hydrator::object($data['invoice'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Invoice::class),
            payload: (string) ($data['payload'] ?? ''),
            provider: (string) ($data['provider'] ?? ''),
            provider_data: Hydrator::object($data['provider_data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument::class) : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
