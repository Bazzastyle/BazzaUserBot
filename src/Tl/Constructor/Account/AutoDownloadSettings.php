<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Media autodownload settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.autoDownloadSettings.html
 *
 * @param Type\AutoDownloadSettings $low Low data usage preset
 * @param Type\AutoDownloadSettings $medium Medium data usage preset
 * @param Type\AutoDownloadSettings $high High data usage preset
 */
final readonly class AutoDownloadSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\AutoDownloadSettings
{
    use ConstructorTrait;

    public const TL = 'account.autoDownloadSettings';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings $low,
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings $medium,
        public \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings $high,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            low: Hydrator::object($data['low'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings::class),
            medium: Hydrator::object($data['medium'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings::class),
            high: Hydrator::object($data['high'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\AutoDownloadSettings::class),
        );
    }
}
