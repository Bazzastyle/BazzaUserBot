<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputInvoiceStarGiftDropOriginalDetails attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGiftDropOriginalDetails.html
 *
 * @param Type\InputSavedStarGift $stargift
 */
final readonly class InputInvoiceStarGiftDropOriginalDetails implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGiftDropOriginalDetails';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift $stargift,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stargift: Hydrator::object($data['stargift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift::class),
        );
    }
}
