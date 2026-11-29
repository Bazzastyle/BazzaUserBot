<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Send paid reactions as the specified peer, fetched using channels.getSendAs.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/paidReactionPrivacyPeer.html
 *
 * @param Type\InputPeer $peer The peer to send reactions as.
 */
final readonly class PaidReactionPrivacyPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\PaidReactionPrivacy
{
    use ConstructorTrait;

    public const TL = 'paidReactionPrivacyPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
        );
    }
}
