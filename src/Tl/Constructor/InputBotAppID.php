<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to fetch information about a direct link Mini App by its ID
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotAppID.html
 *
 * @param int $id [direct link Mini
 *     App](https://core.telegram.org/api/bots/webapps#direct-link-mini-apps) ID.
 * @param int $access_hash Access hash, obtained from the
 *     [botApp](https://docs.madelineproto.xyz/API_docs/constructors/botApp.html)
 *     constructor.
 */
final readonly class InputBotAppID implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotApp
{
    use ConstructorTrait;

    public const TL = 'inputBotAppID';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $access_hash,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
        );
    }
}
