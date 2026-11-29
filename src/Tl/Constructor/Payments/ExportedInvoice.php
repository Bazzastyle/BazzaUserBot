<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Exported invoice deep link
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.exportedInvoice.html
 *
 * @param string $url Exported [invoice deep
 *     link](https://core.telegram.org/api/links#invoice-links)
 */
final readonly class ExportedInvoice implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ExportedInvoice
{
    use ConstructorTrait;

    public const TL = 'payments.exportedInvoice';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
