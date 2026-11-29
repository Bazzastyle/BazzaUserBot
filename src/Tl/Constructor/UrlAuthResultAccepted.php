<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Details about an accepted authorization request, for more info click here »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/urlAuthResultAccepted.html
 *
 * @param string|null $url The URL name of the website on which the user has logged in.
 */
final readonly class UrlAuthResultAccepted implements \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult
{
    use ConstructorTrait;

    public const TL = 'urlAuthResultAccepted';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $url = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: isset($data['url']) ? (string) $data['url'] : null,
        );
    }
}
