<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Secure telegram passport values were received
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionSecureValuesSentMe.html
 *
 * @param list<Type\SecureValue> $values Vector with information about documents and other Telegram
 *     Passport elements that were shared with the bot
 * @param Type\SecureCredentialsEncrypted $credentials Encrypted credentials required to decrypt the
 *     data
 */
final readonly class MessageActionSecureValuesSentMe implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionSecureValuesSentMe';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $values,
        public \Bazzastyle\BazzaUserBot\Tl\Type\SecureCredentialsEncrypted $credentials,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            values: Hydrator::list($data['values'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SecureValue::class),
            credentials: Hydrator::object($data['credentials'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\SecureCredentialsEncrypted::class),
        );
    }
}
