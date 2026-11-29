<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains updates to the blockchain of a conference call, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallChainBlocks.html
 *
 * @param Type\InputGroupCall $call The conference call.
 * @param int $sub_chain_id Subchain ID.
 * @param list<string> $blocks Blocks.
 * @param int $next_offset Offset of the next block.
 */
final readonly class UpdateGroupCallChainBlocks implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGroupCallChainBlocks';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public int $sub_chain_id,
        public array $blocks,
        public int $next_offset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            sub_chain_id: (int) ($data['sub_chain_id'] ?? 0),
            blocks: (array) Hydrator::deep($data['blocks'] ?? []),
            next_offset: (int) ($data['next_offset'] ?? 0),
        );
    }
}
