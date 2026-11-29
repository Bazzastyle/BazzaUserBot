<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Disallow only participants of certain chats
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPrivacyValueDisallowChatParticipants.html
 *
 * @param list<int> $chats Disallowed chat IDs (either a
 *     [chat](https://docs.madelineproto.xyz/API_docs/constructors/chat.html) or
 *     a
 *     [supergroup](https://docs.madelineproto.xyz/API_docs/constructors/channel.html)
 *     ID, verbatim the way it is received in the constructor (i.e. unlike with
 *     bot API IDs, here group and supergroup IDs should be treated in the same
 *     way)).
 */
final readonly class InputPrivacyValueDisallowChatParticipants implements \Bazzastyle\BazzaUserBot\Tl\Type\InputPrivacyRule
{
    use ConstructorTrait;

    public const TL = 'inputPrivacyValueDisallowChatParticipants';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $chats,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            chats: (array) Hydrator::deep($data['chats'] ?? []),
        );
    }
}
