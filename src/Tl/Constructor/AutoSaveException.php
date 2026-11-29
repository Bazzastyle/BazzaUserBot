<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Peer-specific media autosave settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/autoSaveException.html
 *
 * @param Type\Peer $peer The peer
 * @param Type\AutoSaveSettings $settings Media autosave settings
 */
final readonly class AutoSaveException implements \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveException
{
    use ConstructorTrait;

    public const TL = 'autoSaveException';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings $settings,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            settings: Hydrator::object($data['settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoSaveSettings::class),
        );
    }
}
