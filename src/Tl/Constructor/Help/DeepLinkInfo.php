<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Deep link info, see the here for more details
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.deepLinkInfo.html
 *
 * @param string $message Message to show to the user
 * @param bool $update_app An update of the app is required to parse this link
 * @param list<Type\MessageEntity>|null $entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 */
final readonly class DeepLinkInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\DeepLinkInfo
{
    use ConstructorTrait;

    public const TL = 'help.deepLinkInfo';
    public const FLAG_TRUE = ['update_app'];

    public function __construct(
        public string $message,
        public bool $update_app = false,
        public ?array $entities = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
            update_app: (bool) ($data['update_app'] ?? false),
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
        );
    }
}
