<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Auth;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The code was delivered via fragment.com.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auth.sentCodeTypeFragmentSms.html
 *
 * @param string $url Open the specified URL to log into [fragment.com](https://fragment.com) with
 *     the wallet that owns the specified phone number and view the code.
 * @param int $length Length of the delivered code.
 */
final readonly class SentCodeTypeFragmentSms implements \Bazzastyle\BazzaUserBot\Tl\Type\Auth\SentCodeType
{
    use ConstructorTrait;

    public const TL = 'auth.sentCodeTypeFragmentSms';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
        public int $length,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            length: (int) ($data['length'] ?? 0),
        );
    }
}
