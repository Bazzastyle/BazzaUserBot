<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Rich text email link
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textEmail.html
 *
 * @param Type\RichText $text Link text
 * @param string $email Email address
 */
final readonly class TextEmail implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textEmail';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\RichText $text,
        public string $email,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            text: Hydrator::object($data['text'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class),
            email: (string) ($data['email'] ?? ''),
        );
    }
}
