<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Generated invoice of a bot payment
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaInvoice.html
 *
 * @param string $title Product name, 1-32 characters
 * @param string $description Product description, 1-255 characters
 * @param Type\Invoice $invoice The actual invoice
 * @param string $payload Bot-defined invoice payload, 1-128 bytes. This will not be displayed to
 *     the user, use for your internal processes.
 * @param Type\DataJSON $provider_data JSON-encoded data about the invoice, which will be shared
 *     with the payment provider. A detailed description of required
 *     fields should be provided by the payment provider.
 * @param Type\InputWebDocument|null $photo URL of the product photo for the invoice. Can be a photo
 *     of the goods or a marketing image for a service. People
 *     like it better when they see what they are paying for.
 * @param string|null $provider Payments provider token, obtained via
 *     [Botfather](https://t.me/botfather)
 * @param string|null $start_param Unique [bot deep links start
 *     parameter](https://core.telegram.org/api/links#bot-links). If
 *     present, forwarded copies of the sent message will have a URL
 *     button with a [deep
 *     link](https://core.telegram.org/api/links#bot-links) to the bot
 *     (instead of a Pay button), with the value used as the start
 *     parameter. If absent, forwarded copies of the sent message will
 *     have a Pay button, allowing multiple users to pay directly from
 *     the forwarded message, using the same invoice.
 * @param Type\InputMedia|null $extended_media Deprecated
 */
final readonly class InputMediaInvoice implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaInvoice';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public string $description,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Invoice $invoice,
        public string $payload,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $provider_data,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument $photo = null,
        public ?string $provider = null,
        public ?string $start_param = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputMedia $extended_media = null,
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
            provider_data: Hydrator::object($data['provider_data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\InputWebDocument::class) : null,
            provider: isset($data['provider']) ? (string) $data['provider'] : null,
            start_param: isset($data['start_param']) ? (string) $data['start_param'] : null,
            extended_media: isset($data['extended_media']) ? Hydrator::object($data['extended_media'], \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia::class) : null,
        );
    }
}
