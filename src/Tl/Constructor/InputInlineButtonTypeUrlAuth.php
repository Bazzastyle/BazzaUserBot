<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputInlineButtonTypeUrlAuth attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInlineButtonTypeUrlAuth.html
 *
 * @param string $url
 * @param bool $request_write_access
 * @param string|null $fwd_text
 * @param Type\InputUser|null $bot
 */
final readonly class InputInlineButtonTypeUrlAuth implements \Bazzastyle\BazzaUserBot\Tl\Type\InlineButtonType
{
    use ConstructorTrait;

    public const TL = 'inputInlineButtonTypeUrlAuth';
    public const FLAG_TRUE = ['request_write_access'];

    public function __construct(
        public string $url,
        public bool $request_write_access = false,
        public ?string $fwd_text = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputUser $bot = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            request_write_access: (bool) ($data['request_write_access'] ?? false),
            fwd_text: isset($data['fwd_text']) ? (string) $data['fwd_text'] : null,
            bot: isset($data['bot']) ? Hydrator::object($data['bot'], \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class) : null,
        );
    }
}
