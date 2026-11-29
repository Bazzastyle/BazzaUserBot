<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to fetch information about a direct link Mini App by its short name
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotAppShortName.html
 *
 * @param Type\InputUser $bot_id ID of the bot that owns the bot mini app
 * @param string $short_name Short name, obtained from a [Direct Mini App deep
 *     link](https://core.telegram.org/api/links#direct-mini-app-links)
 */
final readonly class InputBotAppShortName implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotApp
{
    use ConstructorTrait;

    public const TL = 'inputBotAppShortName';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputUser $bot_id,
        public string $short_name,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: Hydrator::object($data['bot_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class),
            short_name: (string) ($data['short_name'] ?? ''),
        );
    }
}
