<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A contact
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputBotInlineMessageMediaContact.html
 *
 * @param string $phone_number Phone number
 * @param string $first_name First name
 * @param string $last_name Last name
 * @param string $vcard VCard info
 * @param Type\ReplyMarkup|null $reply_markup Inline keyboard
 */
final readonly class InputBotInlineMessageMediaContact implements \Bazzastyle\BazzaUserBot\Tl\Type\InputBotInlineMessage
{
    use ConstructorTrait;

    public const TL = 'inputBotInlineMessageMediaContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone_number,
        public string $first_name,
        public string $last_name,
        public string $vcard,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_number: (string) ($data['phone_number'] ?? ''),
            first_name: (string) ($data['first_name'] ?? ''),
            last_name: (string) ($data['last_name'] ?? ''),
            vcard: (string) ($data['vcard'] ?? ''),
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
        );
    }
}
