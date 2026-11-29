<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A chat invite was edited
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionExportedInviteEdit.html
 *
 * @param Type\ExportedChatInvite $prev_invite Previous chat invite information
 * @param Type\ExportedChatInvite $new_invite New chat invite information
 */
final readonly class ChannelAdminLogEventActionExportedInviteEdit implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionExportedInviteEdit';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $prev_invite,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $new_invite,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            prev_invite: Hydrator::object($data['prev_invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            new_invite: Hydrator::object($data['new_invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
        );
    }
}
