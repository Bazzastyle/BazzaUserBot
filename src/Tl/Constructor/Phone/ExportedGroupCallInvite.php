<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An invite to a group call or livestream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.exportedGroupCallInvite.html
 *
 * @param string $link Invite link
 */
final readonly class ExportedGroupCallInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\ExportedGroupCallInvite
{
    use ConstructorTrait;

    public const TL = 'phone.exportedGroupCallInvite';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $link,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            link: (string) ($data['link'] ?? ''),
        );
    }
}
