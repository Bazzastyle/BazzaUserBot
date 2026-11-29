<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the current verifier bot ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botVerifierSettings.html
 *
 * @param int $icon Verification icon
 * @param string $company The name of the organization that provides the verification
 * @param bool $can_modify_custom_description Indicates whether the bot is allowed to set a custom
 *     description field for individual verified peers,
 *     different from the `custom_description` provided here.
 * @param Type\TextWithEntities|null $custom_description
 */
final readonly class BotVerifierSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\BotVerifierSettings
{
    use ConstructorTrait;

    public const TL = 'botVerifierSettings';
    public const FLAG_TRUE = ['can_modify_custom_description'];

    public function __construct(
        public int $icon,
        public string $company,
        public bool $can_modify_custom_description = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $custom_description = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            icon: (int) ($data['icon'] ?? 0),
            company: (string) ($data['company'] ?? ''),
            can_modify_custom_description: (bool) ($data['can_modify_custom_description'] ?? false),
            custom_description: isset($data['custom_description']) ? Hydrator::object($data['custom_description'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
