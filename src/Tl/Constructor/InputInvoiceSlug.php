<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An invoice slug taken from an invoice deep link or from the premium_invoice_slug app config
 *     parameter »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceSlug.html
 *
 * @param string $slug The invoice slug
 */
final readonly class InputInvoiceSlug implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceSlug';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
