<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Telegram passport configuration
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.passportConfig.html
 *
 * @param int $hash
 * @param Type\DataJSON $countries_langs Localization
 */
final readonly class PassportConfig implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\PassportConfig
{
    use ConstructorTrait;

    public const TL = 'help.passportConfig';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $countries_langs,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            countries_langs: Hydrator::object($data['countries_langs'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
