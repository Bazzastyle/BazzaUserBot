<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new incoming event; for bots only
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateBotWebhookJSON.html
 *
 * @param Type\DataJSON $data The event
 */
final readonly class UpdateBotWebhookJSON implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateBotWebhookJSON';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: Hydrator::object($data['data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
        );
    }
}
