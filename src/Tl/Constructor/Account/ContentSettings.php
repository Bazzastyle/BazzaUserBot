<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sensitive content settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.contentSettings.html
 *
 * @param bool $sensitive_enabled Whether viewing of sensitive (NSFW) content is enabled
 * @param bool $sensitive_can_change Whether the current client can change the sensitive content
 *     settings to view NSFW content
 */
final readonly class ContentSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\ContentSettings
{
    use ConstructorTrait;

    public const TL = 'account.contentSettings';
    public const FLAG_TRUE = ['sensitive_enabled', 'sensitive_can_change'];

    public function __construct(
        public bool $sensitive_enabled = false,
        public bool $sensitive_can_change = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sensitive_enabled: (bool) ($data['sensitive_enabled'] ?? false),
            sensitive_can_change: (bool) ($data['sensitive_can_change'] ?? false),
        );
    }
}
