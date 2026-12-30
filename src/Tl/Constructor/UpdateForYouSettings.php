<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateForYouSettings attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateForYouSettings.html
 *
 * @param Type\FeedSettings $settings
 */
final readonly class UpdateForYouSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateForYouSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings $settings,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            settings: Hydrator::object($data['settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class),
        );
    }
}
